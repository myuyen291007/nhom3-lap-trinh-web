$code = Get-Clipboard -Raw
[System.IO.File]::WriteAllText("$PWD\app\Views\public\search.php", $code, (New-Object System.Text.UTF8Encoding($false)))
php -l app\Views\public\search.php