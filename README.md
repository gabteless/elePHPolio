# elePHPolio

Controle pessoal de livros feito com PHP e PostgreSQL — a "stack elefante".
O nome é um trocadilho entre *portfolio*, *PHP* e elefante.

## Funcionalidades

- Cadastro, edição e exclusão de livros (nome obrigatório; autor e ano opcionais)
- Situação do livro: **Não lido**, **Lendo** ou **Lido**, cada uma com sua cor
- Estante com capas geradas a partir do nome do livro
- **Resenhas** curtas (até 120 caracteres) liberadas enquanto o livro está como "Lendo"
- **Avaliação** de 0 a 5 estrelas com texto livre, liberada quando o livro é marcado como "Lido"
- **Relatório** com gráfico de pizza: vermelho (não lidos), amarelo (lendo) e verde (lidos)

## Tecnologias

- PHP 8 com PDO
- PostgreSQL 16
- Bootstrap 5 e Chart.js
- Docker / Docker Compose

## Como rodar

Com Docker instalado:

```bash
docker compose up -d --build
```

Acesse http://localhost:8090

O banco `elepholio_1` é criado automaticamente a partir do arquivo `database/schema.sql`.

### Sem Docker

1. Crie o banco `elepholio_1` no PostgreSQL e rode o `database/schema.sql`
2. Configure as variáveis de ambiente `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`
   (ou ajuste os valores padrão em `config/conexao.php`)
3. Habilite a extensão `pdo_pgsql` no PHP
4. Rode o servidor embutido apontando para a pasta `public`:

```bash
php -S localhost:8000 -t public
```

## Estrutura

```
elePHPolio/
├── config/conexao.php      # Conexão com o banco via PDO
├── database/schema.sql     # Criação das tabelas
├── includes/               # Funções e trechos de layout reaproveitados
└── public/                 # Páginas acessadas pelo navegador
```
