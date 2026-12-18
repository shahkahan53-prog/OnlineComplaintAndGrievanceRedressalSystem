@echo off
title Online Complaint and Grievance Redressal System
echo ========================================================
echo  Starting Online Complaint and Grievance Redressal System
echo ========================================================
echo.
echo Opening browser at http://127.0.0.1:8000 ...
timeout /t 2 /nobreak >nul
start http://127.0.0.1:8000
echo.
echo Server is running. Press Ctrl+C in this window to stop.
echo.
php artisan serve
pause

