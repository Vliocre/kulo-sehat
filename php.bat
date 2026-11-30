@echo off
setlocal

for /f "delims=" %%P in ('where php.exe 2^>nul') do (
    set "PHP_EXECUTABLE=%%P"
    goto :run
)

echo PHP executable tidak ditemukan di PATH. 1>&2
exit /b 1

:run
"%PHP_EXECUTABLE%" %*
exit /b %errorlevel%
