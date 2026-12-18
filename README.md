# Sistem Reserva Auditorium FECT

Sistem Reserva Auditorium FECT mak aplikasaun web báziku ne'ebé uza PHP no MySQL/MariaDB atu jere reserva auditorium. Uza-na'in bele kria konta, halo reserva eventu, haree perfil, no haree detallu auditorium. Administradór bele lista, edita, aprova ka rejeita reserva, no jere konta uza-na'in.

## Funsaun Prinsipál

### Uza-na'in

- Registu konta no login.
- Haree eventu ne'ebé aprova ona no loron iha futuru.
- Halo reserva auditorium ho titulu, organizadór, telefone, loron, tempu komesa, tempu remata, no deskrisaun.
- Sistema sei haree ka loron ne'ebé reserva ona no impede reserva loron hanesan.
- Haree perfil no informasaun kona-ba auditorium.

### Administradór

- Aseesu ba área dashboard.
- Haree lista eventu ho páginasaun.
- Edita informasaun eventu no muda status ba **Confirmed** ka **Unconfirmed**.
- Hamos eventu.
- Haree, edita, no hamos konta uza-na'in.
- Muda nivel uza-na'in ba `admin` ka `normal`.

## Teknolojia

- PHP (aplikasaun iha parte servidor)
- MySQL ka MariaDB
- HTML5
- CSS3
- JavaScript
- CKEditor no KCFinder
- phpMyAdmin, ne'ebé bele uza atu importa database

## Rekuzitu

- XAMPP, WAMP, ka Apache server ho PHP
- PHP 8.1 ka versaun kompatível
- MySQL ka MariaDB
- Navegadór web moderne
- Extensaun PHP `mysqli` ativu

## Estrutura Projetu

```text
AUDITORIUM-BOOKING-APP/
|-- index.php             # Págin home públiku
|-- koneksaun.php         # Konfigurasaun koneksaun MySQL
|-- header.php
|-- footer.php
|-- style.css
|-- main.js
|-- accordion.js
|-- admin/                # Págin login, dashboard, no administrasaun
|-- user/                 # Págin uza-na'in no prosesu reserva
|-- database/
|   `-- auditorium.sql    # Dump database
|-- img/                  # Imajen no logu aplikasaun
|-- fonts/                # Fonte CSS
`-- README.md
```

## Instalasaun iha Windows

### 1. Kopia projetu

Kopia pasta projetu ba direktoriu web server, ezemplu:

```text
C:\xampp\htdocs\AUDITORIUM-BOOKING-APP
```

Se uza folder ho naran diferente, troka URL baze hanesan tuir naran pasta.

### 2. Hahú Apache no MySQL

Hahú Apache no MySQL iha painel XAMPP.

### 3. Kria no importa database

1. Loke `http://localhost/phpmyadmin`.
2. Kria database ho naran `auditorium`.
3. Hili database `auditorium`.
4. Loke parte **Import**.
5. Hili [database/auditorium.sql](database/auditorium.sql).
6. Klik **Import**.

### 4. Ajusta koneksaun database

Koneksaun default iha [koneksaun.php](koneksaun.php) mak:

```php
$server = 'localhost';
$username = 'root';
$password = '';
$database = 'auditorium';
```

Se ita nia MySQL uza username, password, ka host diferente, troka valor sira iha [koneksaun.php](koneksaun.php).

### 5. Ajusta estrutura database

Kode reserva iha [user/booking.php](user/booking.php) uza koluna `id_user` iha tabela `book`. SQL dump orijinal iha koluna ida ne'e seidauk inklui. Atu hadia nia estrutura, executa SQL ida ne'e iha phpMyAdmin:

```sql
ALTER TABLE `book`
ADD COLUMN `id_user` INT NULL AFTER `id_event`;

ALTER TABLE `user`
MODIFY `nivel` enum('admin','normal') NOT NULL DEFAULT 'normal';
```

Ajustamentu ne'e bele uza atu rai refereensia ba uza-na'in ne'ebé halo reserva no atu rejistu foun hetan nivel `normal` otomátikamente.

### 6. Loke aplikasaun

Loke págin públiku:

```text
http://localhost/AUDITORIUM-BOOKING-APP/
```

Loke págin login administrasaun no uza-na'in:

```text
http://localhost/AUDITORIUM-BOOKING-APP/admin/index.php
```

Tuir login no nivel uza-na'in, sistema bele redirect ba:

- Dashboard administrasaun: `admin/master.php`
- Área uza-na'in: `user/home.php`

## Estrutura Database

### Tabela `book`

Tabela ne'e rai dadus reserva eventu:

- `id_event`
- `title`
- `responsavel`
- `phone_nu`
- `date`
- `start`
- `end`
- `desk`
- `status`
- `id_user` (rekomenda aumenta hanesan dokumenta iha leten)

Status reserva:

- `accept` = reserva aprova ona
- `not_accept` = reserva seidauk aprova

### Tabela `user`

Tabela ne'e rai konta uza-na'in:

- `id_user`
- `username`
- `password`
- `email`
- `nivel` (`admin` ka `normal`)

### Tabela `detail`

Tabela ne'e rai informasaun auditorium:

- `name`
- `location`
- `capacity`
- `days_opened`
- `open`
- `close`

## Fluxu Reserva

1. Uza-na'in login.
2. Uza-na'in loke págin booking.
3. Uza-na'in prense titulu, responsavel, telefone, loron, tempu, no deskrisaun.
4. Sistema verifica ba loron ne'ebé iha ona.
5. Reserva rai ho status `not_accept`.
6. Administradór loke lista eventu.
7. Administradór edita reserva no muda status ba `accept`.
8. Eventu ho status `accept` no loron iha futuru aparece iha págin home.

## Nota Seguransa no Mantensaun

Aplikasaun ne'e uza atu aprendizajen no prototipu. Antes uza iha ambiente produksaun, halo ona melhorias tuir mai:

- Uza `password_hash()` no `password_verify()` atu proteje password.
- Uza prepared statements atu prevene SQL injection.
- Proteje session no área administrasaun ho verifikasaun nivel iha kada págin restritu.
- Valida tempu komesa no tempu remata atu evita tempu inválidu.
- Impede reserva loron no tempu hotu ne'ebé konflitu, la'ós loron de'it.
- Proteje funsaun delete no update ho autorizasaun no CSRF token.
- Usa environment variables ka konfigurasaun liu-lá.

## Autor no Kontaktu

Projeitu ne'e dezenvolve iha kontektu sistema reserva Auditorium FECT, Faculdade Engenharia, Ciencia e Tecnologia, UNTL.
