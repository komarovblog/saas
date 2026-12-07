@echo off
setlocal
cd /d "%~dp0.."
if not exist composer.json goto failed
php -v || goto failed
if not exist .env (
    copy /Y .env.example .env >nul || goto failed
)
call composer validate --no-check-lock || goto failed
call composer install --no-interaction --prefer-dist || goto failed
call composer check-platform-reqs || goto failed
if not exist public\assets\tabler mkdir public\assets\tabler
if not exist public\assets\tabler\tabler.min.css (
    curl.exe --fail --location --silent --show-error --retry 2 --output public\assets\tabler\tabler.min.css.tmp "https://cdn.jsdelivr.net/npm/@tabler/core@1.7.5/dist/css/tabler.min.css" || goto failed
    move /Y public\assets\tabler\tabler.min.css.tmp public\assets\tabler\tabler.min.css >nul || goto failed
)
php bin\console --version || goto failed
php bin\console lint:twig templates || goto failed
php tests\Core\smoke.php || goto failed
echo PASS: DEV-001A local bootstrap and smoke checks
exit /b 0

:failed
echo FAIL: DEV-001A setup or check failed
exit /b 1
