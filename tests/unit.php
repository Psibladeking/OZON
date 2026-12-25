<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/core.php';

use App\Models\User;
use App\Models\Product;
use App\Services\Money;
use App\Services\Cart;
use App\Services\Validator;
use App\Services\ImageStorage;
use App\Services\Security;

$checks = 0;
function check(bool $condition, string $label): void
{
    global $checks;
    if (!$condition) {
        fwrite(STDERR, "FAIL: $label\n");
        exit(1);
    }
    $checks++;
    echo "PASS: $label\n";
}
function rejects(callable $fn): bool
{
    try {
        $fn();
        return false;
    } catch (InvalidArgumentException) {
        return true;
    }
}

check(Money::fromDecimal('10.25') === 1025, 'parse exact decimal');
check(Money::fromDecimal('19.9') === 1990, 'parse single fractional digit');
check(Money::fromDecimal('0.01') + Money::fromDecimal('0.10') === 11, 'no float rounding');
check(Money::toDecimal(1025) === '10.25', 'format exact decimal');
check(Money::display(100025) === '1 000,25 ₽', 'currency formatting');
check(rejects(fn() => Money::fromDecimal('1e3')), 'reject scientific notation');
check(rejects(fn() => Money::fromDecimal('1.234')), 'reject fractional overflow');
check(rejects(fn() => Money::fromDecimal('-3')), 'reject negative prices');
check(Validator::positiveId('123') === 123 && Validator::positiveId('-1') === null, 'validate identifiers');
check(Validator::name('Иван-Петров') && Validator::name('O’Connor') && !Validator::name('<b>bad'), 'validate Unicode names');
check(Validator::email('student@example.com') && !Validator::email('bad'), 'email validation');
check(Validator::password('long passphrase 123') && !Validator::password('short'), 'password length');
check(!Validator::password(str_repeat('a',73)) && !Validator::password("long password\0abc"), 'password byte limit and NUL');
$hash = password_hash('long passphrase 123', PASSWORD_DEFAULT);
$user = new User(1, 'Иван', 'Петров', null, 'ivan@example.com', $hash, 'user', 2);
check($user->verifyPassword('long passphrase 123') && !$user->verifyPassword('wrong'), 'password hash verification');
check($user->getFullName() === 'Петров Иван' && $user->getAuthVersion() === 2, 'user object');
$product = Product::fromArray(['id'=>3, 'title'=>'Item', 'description'=>'Example','price'=>'0.10','image'=>'no-image.png', 'category'=>'test']);
check($product->getPriceCents() === 10 && $product->getImageUrl() === '/product-image.php?file=no-image.png', 'product hydration');
$_SESSION = [];
check(Cart::add(3) && Cart::add(3) && Cart::contents() === [3=>2], 'add products to cart');
$summary = Cart::summarize(Cart::contents(), [$product]);
check($summary['total'] === 20 && $summary['missing'] === 0, 'cart calculates exact amounts');
Cart::remove(3);
check(Cart::contents() === [], 'remove product');
$_SESSION['cart'] = [3=>99];
check(!Cart::add(3), 'maximum quantity enforced');
$_SESSION['cart'] = [3=>2, 4=>1];
check(Cart::summarize(Cart::contents(), [$product])['missing'] === 1, 'stale product detected');
Cart::clear();
check(Cart::contents() === [], 'clear cart');
$token = Security::csrfToken();
check(strlen($token) === 64 && Security::csrfToken() === $token && str_contains(csrf_field(), $token), 'CSRF token generation');
check(e('<script>') === '&lt;script&gt;', 'HTML escaping');
$storage = new ImageStorage(APP_ROOT . '/storage/products');
$resolved = $storage->resolve('../config/db.php');
check(basename($resolved['path']) === 'no-image.png' && $resolved['mime'] === 'image/png', 'image traversal rejected');
check(class_exists(App\Controllers\UserController::class) && class_exists(App\Controllers\OrderController::class), 'controller autoload');
check(class_exists(App\Repositories\OrderRepository::class) && class_exists(App\Services\RateLimiter::class), 'repository/service autoload');
echo "OK: $checks checks\n";
