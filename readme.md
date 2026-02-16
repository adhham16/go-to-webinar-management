<!DOCTYPE html>
<html>


<body>

<h1>GoToWebinar PHP Integration (Custom MVC)</h1>

<h2>Requirements</h2>

<ul>
    <li>PHP 8.2+</li>
    <li>Composer</li>
    <li>MySQL</li>
</ul>

<h2>Composer Setup</h2>

<p>Install dependencies:</p>

<code>
composer install
</code>

<h2>Environment Configuration</h2>

<p>Copy the example environment file:</p>

<code>
cp .env.example .env
</code>

<p>Edit <b>.env</b>:</p>

<code>
DB_HOST=127.0.0.1<br>
DB_NAME=go_to_webinar<br>
DB_USER=root<br>
DB_PASS=<br><br>

GOTO_CLIENT_ID=<br>
GOTO_CLIENT_SECRET=<br>
GOTO_ORGANIZER_KEY=
</code>

<h2>Database Setup</h2>

<p>Create database:</p>

<code>
CREATE DATABASE go_to_webinar;
</code>

<p>Import schema:</p>

<code>
mysql -u root -p go_to &lt; database/go-to.sql
</code>



<h2>Notes</h2>

<ul>
    <li>Custom PHP MVC architecture</li>
    <li>Repository Pattern</li>
    <li>Service Layer</li>
    <li>Dependency Injection</li>
    <li>AJAX Forms</li>
    <li>CSRF Protection</li>
</ul>

</body>
</html>
