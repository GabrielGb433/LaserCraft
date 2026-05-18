@echo off
setlocal
set NODE_PATH=C:\laragon\bin\nodejs\node-v22\node.exe
cd C:\laragon\www\lasercraft
"%NODE_PATH%" setup-admin.js
endlocal
pause
