

# BEM VINDO AO GERENCIADOR DE ARQUIVOS DOCUMENT DOM

Para rodar essa aplicação em sua máquina siga na ordem os seguintes passos:

## 0 - Antes de começar, garanta que em sua máquina estejam instalados:

- PHP 8.3 ou superior 
- Composer 2.8.10 ou superior
- Biblioteca Libre Office
- Node.js
- MySQL
- XAMPP (Opcional)

### Observações:

- O DOMPDF (PDF) é instalado via "composer install" (não vem junto no GitHub, pois a pasta vendor não é versionada).
- Extensões do PHP não são instaladas pelo Composer. Se o "composer install" acusar falta de alguma (ex: mbstring, gd, zip, pdo_mysql), habilite no seu php.ini e tente novamente.

## 1 - Importe o código do repositório GitHub clonando sua url ou instalando ele como .zip e abra-o utilizando de um editor de códigos que tenha suporte laravel, à sua escolha. 
       (Recomendado: Visual Studio Code)

## 2 - Abra o seu Mysql Workbench e crie o Schema "documentdom"


## 3 - Crie uma cópia do arquivo ".env.example" e renomeie a cópia para ".env"


## 4 - No campo "DB_CONNECTION=mysql" do ".env" descomente e coloque as informações de seu banco de dados (Nome do banco, usuário e senha)


## Abra o terminal e nele, digite esses comandos em ordem:


## 5 - Use o comando "composer install"

```bash
composer install
```

## 6 - Use o comando "php artisan key:generate"

```bash
php artisan key:generate
```

## 7 - Após instalar, use o comando "npm install"

```bash
npm install
```

## 8 - Use "php artisan migrate" para migrar as informações do banco de dados

```bash
php artisan migrate
```

## 9 - Use o comando "php artisan storage:link"

```bash
php artisan storage:link
```

## 10 - Exclua a página do terminal e abra outras duas. 

- Na primeira digite "npm run dev"

```bash
npm run dev
```

- Na segunda digite "php artisan serve" e clique no link que aparecer

```bash
php artisan serve
```

---

**Pronto! Agora você pode utilizar do Document DOM!**
