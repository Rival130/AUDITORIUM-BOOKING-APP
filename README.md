# Sistema Reserva Auditorium FECT

Sistema Reserva Auditorium FECT mak aplikasaun web báziku ho PHP no
MySQL/MariaDB atu rejistu reserva auditorium, jere konta uza-na'in, no aprova
eventu.

## Funsaun

### Uza-na'in

- Kria konta no tama ba sistema.
- Haree eventu aprova no iha loron futuru.
- Haree avizu ne'ebé publika.
- Submete proposta reserva ho titulu, responsável, telefone, loron, tempu,
  no deskrisaun.
- Haree perfil no informasaun auditorium.

### Administradór

- Haree dashboard no estatístika reserva.
- Haree, edita, aprova, ka hamos eventu.
- Kria eventu no jere avizu iha pájina ketak.
- Haree, edita, ka hamos konta uza-na'in.
- Troka nivel uza-na'in ba `admin` ka `normal`.

## Teknolojia

- PHP no extenssaun `mysqli`
- MySQL ka MariaDB
- HTML5, CSS3, no JavaScript
- Bootstrap 5.3
- CKEditor no KCFinder

## Rekizitu

- PHP 8.1 ka versaun kompatível
- Apache ka servidór web PHP seluk
- MySQL 5.7+ ka MariaDB 10.4+
- Navegadór web
- Extenssaun PHP `mysqli`

## Instalasaun iha Windows

### 1. Kopia projetu

Kopia pasta projetu ba diretóriu web server. Ho XAMPP, normalmente:

```text
C:\xampp\htdocs\AUDITORIUM-BOOKING-APP
```

### 2. Hahú Apache no MySQL

Hahú Apache no MySQL iha XAMPP Control Panel.

### 3. Importa database

1. Loke `http://localhost/phpmyadmin`.
2. Kria database ho naran `auditorium`.
3. Hili database ne'e no loke **Import**.
4. Hili `database/auditorium.sql`.
5. Klik **Import**.

Se ita importa database versaun uluk foin ba, ejecuta
`database/upgrade.sql` iha separador SQL.

### 4. Konfigurasaun koneksaun

Verifika no ajusta [koneksaun.php](koneksaun.php):

```php
$server = 'localhost';
$username = 'root';
$password = '';
$database = 'auditorium';
```

Troka valor sira nee tuir konfigurasaun MySQL/MariaDB iha ita nia komputador.

### 5. Loke aplikasaun

Págin públiku:

```text
http://localhost/AUDITORIUM-BOOKING-APP/
```

Págin login:

```text
http://localhost/AUDITORIUM-BOOKING-APP/admin/index.php
```

Husi login, sistema redirect ba:

- Dashboard administradór: `admin/master.php`
- Págin uza-na'in: `user/home.php`

## Estrutura Projetu

```text
AUDITORIUM-BOOKING-APP/
|-- index.php             # Págin home públiku
|-- koneksaun.php         # Konfigurasaun MySQL
|-- header.php
|-- footer.php
|-- style.css
|-- main.js
|-- accordion.js
|-- admin/                # Login no administrasaun
|-- user/                 # Área uza-na'in no reserva
|-- database/
|   |-- auditorium.sql    # Dump database kompletu
|   `-- upgrade.sql       # Migrasaun ba instalasaun uluk
|-- img/                  # Imajen no logu
|-- fonts/                # Fonte
|-- .gitignore
|-- SECURITY.md
`-- README.md
```

## Estrutura Database

### Tabela `book`

| Koluna | Deskrisaun |
| --- | --- |
| `id_event` | Identifikadór reserva |
| `id_user` | Referénsia uza-na'in ne'ebé hala'o reserva |
| `title` | Titulu eventu |
| `responsavel` | Naran responsavel |
| `phone_nu` | Numeru telemóvel |
| `date` | Loron reserva |
| `start` | Oras komesa |
| `end` | Oras remata |
| `desk` | Deskrisaun eventu |
| `status` | `accept` ou `not_accept` |

### Tabela `user`

| Koluna | Deskrisaun |
| --- | --- |
| `id_user` | Identifikadór konta |
| `username` | Naran uza-na'in |
| `password` | Password konta |
| `email` | Diresaun email |
| `nivel` | `admin` ka `normal` |

### Tabela `tbla_avizu`

| Koluna | Deskrisaun |
| --- | --- |
| `id_avizu` | Identifikadór avizu |
| `loron` | Loron ba avizu |
| `titulu_avizu` | Titulu avizu |
| `deskrisaun_avizu` | Deskrisaun avizu |
| `data_publika` | Data publikasaun |
| `user` | Autor avizu |
| `status` | `draft` ka `published` |

### Tabela `detail`

Tabela `detail` rai naran, lokalizasaun, kapasidade, loron servisu, oras
kabuk, no oras taka auditorium.

## Fluxu Reserva

1. Uza-na'in tama ba sistema.
2. Uza-na'in prense formuláriu reserva.
3. Sistema verifika loron ne'ebé eziste ona iha tabela `book`.
4. Reserva rai ho status `not_accept`.
5. Administradór reviza no edita reserva.
6. Administradór muda status ba `accept`.
7. Eventu aprova no iha loron iha futuru mosu iha págin públiku no uza-na'in.

## Konta Demo

SQL dump inklui konta demonstrasaun ho password iha textu klaru. Konta sira
nee ba aprendizajen no teste de'it. Antes deploy, troka password hotu, hamos
dadus demo ne'ebé la presiza, no implementa hash password.

Nota detalha kona-ba seguransa iha [SECURITY.md](SECURITY.md).

## Kontribui

Hili foti rama foun, halo mudansa ne'ebé foku no mensurável, no teste fluxu
públiku, login, reserva, no administrasaun antes haruka pull request.
