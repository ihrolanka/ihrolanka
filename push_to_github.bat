@echo off
title IHROL - Push to GitHub
color 0A
cd /d "%~dp0"

echo ==========================================================
echo   INTERNATIONAL HUMAN RIGHTS ORGANIZATION LANKA (IHROL)
echo   Pushing All Project Files to GitHub...
echo ==========================================================
echo.
echo Target Repository: https://github.com/ihrolanka/ihrolanka.git
echo.

git push -u origin main

echo.
echo ==========================================================
if %ERRORLEVEL% EQU 0 (
    echo [SUCCESS] All files uploaded to GitHub successfully!
) else (
    echo [NOTICE] Please complete the GitHub sign-in above if prompted.
)
echo ==========================================================
echo.
pause
