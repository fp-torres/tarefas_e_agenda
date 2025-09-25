Versionamento & Ambiente

Este repositório é composto por dois módulos: frontend (React + Vite + TS) e backend (Laravel 10).
Abaixo estão as versões utilizadas, a política de versionamento e como conferir/atualizar com segurança.

🔧 Ferramentas (recomendado)
Tool	Versão
Node.js	20.x LTS (recomendado)
npm	10.x (ou compatível com Node 20)
PHP	≥ 8.1 (XAMPP/WAMP ou nativo)
Composer	2.x
MySQL/MariaDB	MySQL 8.x / MariaDB 10.x (ou SQLite para dev)
Git	2.4x+

Dicas:
• No Windows, habilite “Long Paths” e git config --system core.longpaths true para evitar erros em dependências com caminhos longos.
• Para Composer via ZIP, garanta extension=zip ativa no php.ini da CLI.

🖥️ Frontend — React/Vite/TS

Gerenciador: npm
Pasta: /frontend

Dependência	Versão
react	^19.1.1
react-dom	^19.1.1
vite	^7.1.7
typescript	~5.8.3
@vitejs/plugin-react	^5.0.3
eslint	^9.36.0
@types/react	^19.1.13
@types/react-dom	^19.1.9
typescript-eslint	^8.44.0
eslint-plugin-react-hooks	^5.2.0
eslint-plugin-react-refresh	^0.4.20
globals	^16.4.0

Scripts úteis

# dentro de /frontend
npm run dev        # dev server
npm run build      # build de produção
npm run preview    # pré-visualização do build
npm run lint       # lint

🗄️ Backend — Laravel 10

Gerenciador: Composer
Pasta: /backend

Dependência	Versão
php	^8.1
laravel/framework	^10.0
laravel/sanctum	^3.2
guzzlehttp/guzzle	^7.2
laravel/tinker	^2.8

Dev (opcional)

DevDependency	Versão
phpunit/phpunit	^10.0
laravel/sail	^1.18
laravel/pint	^1.0
nunomaduro/collision	^7.0
spatie/laravel-ignition	^2.0
fakerphp/faker	^1.9.1
mockery/mockery	^1.4.4

Comandos úteis

# dentro de /backend
composer install
cp .env.example .env   # no Windows: copy .env.example .env
php artisan key:generate
php artisan serve
php artisan --version  # mostra versão do Laravel

✅ Como checar versões localmente
node -v        # Node
npm -v         # npm
php -v         # PHP (da CLI)
composer -V    # Composer
php -m | findstr /I zip   # verifica extensão zip
php artisan --version     # Laravel

📐 Política de Versionamento

Projeto (app): segue SemVer (MAJOR.MINOR.PATCH), ex.: v1.3.2.

MAJOR: mudanças incompatíveis (ex.: upgrade Laravel major, quebra de API).

MINOR: novos recursos compatíveis.

PATCH: correções sem quebra.

API do backend: versionada por rota (ex.: /api/v1/...).
Ao introduzir quebras, subir para /api/v2 e manter deprecações documentadas por um ciclo.

Frontend: segue SemVer; mudanças que exigem novo backend major devem ser refletidas na matriz de compatibilidade (abaixo).

🔗 Matriz de Compatibilidade (exemplo)
Frontend	Backend (API)	Notas
v1.x	v1 (Laravel 10)	Padrão
v2.x	v2 (Laravel 10+)	Quebras de contrato na API

Atualize esta tabela conforme lançar novas versões.

🔄 Estratégia de Branches e Tags

main: estável, pronto para produção.

develop (opcional): integração contínua de features.

**feature/nome: novas funcionalidades.

**hotfix/nome: correções urgentes.

tags: vX.Y.Z no root repo para releases do sistema.
Se precisar, use tags separadas por módulo: frontend@vX.Y.Z, backend@vX.Y.Z.

🧾 Changelog

Manter CHANGELOG.md no padrão Keep a Changelog.

Use Conventional Commits (ex.: feat:, fix:, docs:, refactor:) para facilitar geração automática.

⬆️ Como atualizar com segurança

Crie branch (feature/upgrade-xxx).

Frontend (em /frontend):

npm outdated
npm i <pacote>@latest
npm run build


Backend (em /backend):

composer outdated
composer update vendor/pacote --with-all-dependencies
php artisan test   # se usar testes
php artisan migrate --pretend  # revise antes de aplicar


Verifique compatibilidade da API (contratos/types).

Atualize versões no README e CHANGELOG.

Tagueie release: git tag vX.Y.Z && git push --tags.

🗂️ Fixando versões / Reprodutibilidade

Frontend: commitar package-lock.json (ou pnpm-lock.yaml/yarn.lock).

Backend: commitar composer.lock.

Use .nvmrc (Node) e .php-version (opcional) para padronizar versões da equipe/CI.

📎 Versões atuais deste projeto

Frontend

React ^19.1.1

React DOM ^19.1.1

Vite ^7.1.7

TypeScript ~5.8.3

Backend

Laravel 10.x (laravel/framework:^10.0)

PHP ≥ 8.1

Sanctum ^3.2

Guzzle ^7.2

PHPUnit ^10.0 (dev)

Atualize esta lista quando fizer upgrades de dependências.

