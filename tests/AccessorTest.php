<?php

declare(strict_types=1);

namespace kim\present\lib\accessor\tests;

use kim\present\lib\accessor\Accessor;
use kim\present\lib\accessor\ArrayProp;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use function kim\present\lib\accessor\access;

class Secret{
    public static int $counter = 5;
    private string $name = "secret";
    protected array $list = ["a" => 1];
    private ?Secret $child = null;

    public function __construct(?Secret $child = null){
        $this->child = $child;
    }

    public function name() : string{
        return $this->name;
    }

    private function add(int $a, int $b) : int{
        return $a + $b;
    }

    private static function twice(int $a) : int{
        return $a * 2;
    }

    public function list() : array{
        return $this->list;
    }
}

final class AccessorTest extends TestCase{
    public function testReadsAndWritesPrivateProperty() : void{
        $secret = new Secret();
        $accessor = Accessor::from($secret);
        self::assertSame("secret", $accessor->name);

        $accessor->name = "changed";
        self::assertSame("changed", $secret->name());
    }

    public function testHelperFunction() : void{
        self::assertInstanceOf(Accessor::class, access(new Secret()));
    }

    public function testCallsPrivateMethods() : void{
        $accessor = Accessor::from(new Secret());
        self::assertSame(7, $accessor->add(3, 4));
        self::assertSame(8, $accessor->twice(4));
    }

    public function testStaticAccessByClassName() : void{
        $accessor = Accessor::from(Secret::class);
        self::assertSame(5, $accessor->counter);
        self::assertSame(6, $accessor->twice(3));

        $accessor->counter = 9;
        self::assertSame(9, Secret::$counter);
        Secret::$counter = 5;
    }

    public function testMemberAccessNeedsObject() : void{
        $this->expectException(RuntimeException::class);
        Accessor::from(Secret::class)->name;
    }

    public function testUnknownClass() : void{
        $this->expectException(RuntimeException::class);
        /** @noinspection PhpUndefinedClassInspection */
        Accessor::from("kim\\present\\lib\\accessor\\tests\\NoSuchClass");
    }

    public function testUnknownProperty() : void{
        $accessor = Accessor::from(new Secret());
        self::assertFalse(isset($accessor->missing));
        self::assertTrue(isset($accessor->name));
        $this->expectException(RuntimeException::class);
        $accessor->missing;
    }

    public function testArrayProperty() : void{
        $secret = new Secret();
        $list = Accessor::from($secret)->list;
        self::assertInstanceOf(ArrayProp::class, $list);
        self::assertCount(1, $list);
        self::assertSame(1, $list["a"]);
        self::assertTrue(isset($list["a"]));

        $list["b"] = 2;
        $list[] = 3;
        unset($list["a"]);
        self::assertSame(["b" => 2, 0 => 3], $secret->list());
        self::assertSame(["b" => 2, 0 => 3], iterator_to_array($list));
    }

    public function testArrayWrapCanBeDisabled() : void{
        $list = Accessor::from(new Secret(), Accessor::FLAG_WRAP_NONE)->list;
        self::assertSame(["a" => 1], $list);
    }

    public function testObjectWrap() : void{
        $inner = new Secret();
        $accessor = Accessor::from(new Secret($inner), Accessor::FLAG_WRAP_ALL);
        $child = $accessor->child;
        self::assertInstanceOf(Accessor::class, $child);
        self::assertSame($inner, $child->__getObject());
        self::assertSame("secret", $child->name);

        $plain = Accessor::from(new Secret($inner), Accessor::FLAG_WRAP_NONE);
        self::assertSame($inner, $plain->child);
    }

    public function testWrappersAreUnwrappedOnAssignment() : void{
        $secret = new Secret();
        $accessor = Accessor::from($secret, Accessor::FLAG_WRAP_ALL);
        $accessor->list = $accessor->list;
        self::assertSame(["a" => 1], $secret->list());

        $inner = new Secret();
        $accessor->child = Accessor::from($inner, Accessor::FLAG_WRAP_ALL);
        self::assertSame($inner, $accessor->__getDirect("child"));
    }

    public function testOriginalGetters() : void{
        $secret = new Secret();
        $accessor = Accessor::from($secret);
        self::assertSame(Secret::class, $accessor->__getClass());
        self::assertSame($secret, $accessor->__getObject());
        self::assertSame(Secret::class, $accessor->__getReflection()->getName());
        self::assertNull(Accessor::from(Secret::class)->__getObject());
    }
}
