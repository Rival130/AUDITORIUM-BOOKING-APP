# Seguransa

Aplikasaun ne'e ba aprendizajen no demonstrasaun. Antes uza iha ambiente
produsaun:

- Troka konta/password demo hotu, configura database ho utilizadór no
  password seguru, no limita permisaun database ba ne'ebé aplikasaun presiza.
- Uza HTTPS. Cookie sesssaun `Secure` ativa automaticamente bainhira
  koneksaun HTTPS.
- Password konta foun no password ne'ebé troka rai ho `password_hash()`.
  Login uza `password_verify()` no atualiza password legadu ne'ebé iha textu
  klaru ba hash depois de autentikasaun susesu.
- Pájin no endpoint administrasaun verifica role iha servidor. Sesssaun
  remata depois minutu 30 la iha atividade.
- Formuláriu no asaun API ne'ebé muda dadus verifika token CSRF. SQL CRUD
  utiliza statement prepared; input sai escaping bainhira renderiza.
- Kontentu avizu sanitiza ho lista tag HTML no ligasaun ne'ebé permitidu.
- Erro PHP la hatudu ba vizitante; koneksaun database responde ho mensajen
  jerál no detalhe erro rai iha log servidor.
- Sistema atual la suporta upload imajen eventu. Se aumenta upload, valida
  tipu kontentu, tamañu, naran ficheiru no lokalizasaun armazenamentu.

Implementa rate limiting login, MFA ba konta administradór, backup no
monitorizasaun log antes loke aplikasaun ba Internet.
