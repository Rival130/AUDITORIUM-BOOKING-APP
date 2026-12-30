# Seguransa

Aplikasaun ne'e dezenvolve ba aprendizajen no demonstrasaun. Labele uza dala
rahun iha ambiente produksaun to'o problema seguransa importante sira tuir mai
selesa ona:

- Password iha database estokadu iha textu klaru. Implementa `password_hash()`
  no `password_verify()`.
- Uza prepared statements iha `mysqli` atu prevene SQL injection.
- Verifika session no nivel uza-na'in iha kada págin administrasaun.
- Adisiona CSRF token ba formuláriu ne'ebe muda ou hamos dadus.
- Valida no impede konflitu loron no tempu entre reserva.
- Proteje pasta upload no limita tipu no tamañu ficheiru.
- Foti seña/kredensiál husi kode no uza konfigurasaun ambiente.

Se ita hetan vulnerabilidade seguransa, informasaun ba ema ne'ebe jere
rekursu/fakuldade liu-liu inisial hodi rezolve problema antes publika dadus
técniku.
