"""Безопасные проверки локального HTTP-сервера; не создаёт аккаунты и заказы.
Запуск: python tests/http_smoke.py http://ozonoviy-sloy.local
На другом порту/адресе передайте URL из OSPanel.
"""
import re
import sys
import urllib.request
import urllib.error
import http.cookiejar

base = (sys.argv[1] if len(sys.argv) > 1 else 'http://ozonoviy-sloy.local').rstrip('/')
jar = http.cookiejar.CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))

def request(path, data=None):
    req = urllib.request.Request(base + path, data=data)
    try:
        with opener.open(req, timeout=10) as response:
            return response.status, response.read(), response.headers
    except urllib.error.HTTPError as error:
        return error.code, error.read(), error.headers

def require(condition, label):
    if not condition:
        raise AssertionError(label)
    print("PASS:", label)

for path in ('/register.php','/login.php'):
    code, body, headers = request(path)
    require(code == 200 and re.search(br'name="csrf_token" value="[a-f0-9]{64}"', body), f'{path}: CSRF token rendered')
    require(headers.get('X-Content-Type-Options') == 'nosniff', f'{path}: nosniff')

for path in ('/actions/add_to_cart.php','/actions/update-cart.php','/actions/create-order.php','/actions/logout.php',
             '/actions/login-action.php','/actions/register_action.php','/actions/change_password_action.php','/admin/save-product.php'):
    require(request(path)[0] == 405, f'{path}: GET rejected')
    require(request(path,b'')[0] == 403, f'{path}: POST without CSRF rejected')

for path in ('/database.sql','/config/db.php','/config/local.php','/core.php','/app/Models/User.php','/storage/products/no-image.png'):
    require(request(path)[0] in (403,404), f'{path}: private files inaccessible')

code, data, headers = request('/product-image.php?file=../config/db.php')
require(code == 200 and data.startswith(b'\x89PNG\r\n\x1a\n') and headers.get('Content-Type') == 'image/png',
        'image traversal returns safe placeholder')
print('OK: HTTP smoke checks passed')
