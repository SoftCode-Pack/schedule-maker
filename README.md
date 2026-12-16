# Schedule-maker
---
## About app structure

- **Yii2 framework:** the application is built with this MVC structured php framework. [See yii2 documentation](https://www.yiiframework.com/doc/guide/2.0/en)

- **React:**: for complex design I use react js through inertia which is an extension that creates an API layer between yii2 and react [See inertia documentation](https://crenspire.github.io/yii2-inertia/guide/introduction)

- for testing email sending locally, I use **Mailpit**. The docker compose downloads it. [See Malpit documentation](https://mailpit.axllent.org/docs/)
---

## Install and run (linux)

### Dev

#### Requirements

- node (version 24 <)

- docker (version 17.04 <)

#### Commands

1. In project root (/scedule-maker). Copy env example into env, you can modify it.

```bash
cp .env.example .env
```

2. start the docker

```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yaml up -d
```

3. install yii2 dependencies:

```bash
docker compose exec app composer install
```

4. giving permission to nginx

```bash
sudo chown -R www-data:www-data ./app/runtime ./app/web/assets
```

5. install react dependencies:

```bash
cd app/react_frontend/
npm install
```

6. run react

```bash
npm run dev
```

#### Result

 - Yii will run on http://localhost:8000/

- Mailpit on: http://localhost:8025/

- To connect postgres db to a client, see its settings in .env

- react won't be accessible via browser, it communicates with yii container

During development you may need to modify the permission settings of yii generated files (e.g.: migrations)

#### Shut down

- stop docker (in project root)
 
```bash
docker compose -f docker-compose.yml -f docker-compose.dev.yaml down
```
---