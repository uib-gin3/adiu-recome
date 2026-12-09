# ReCome

Weekly meal planning and grocery list management for practice 1 of subject 21724, Aplicacions Distribuïdes a Internet i Interfícies d'Usuari (ADIU), Universitat de les Illes Balears.

Using this assignment, we make something useful for our lives ;)

This practice follows the KISS (Keep It Simple Stupid) principle both in the code and in this text. Nowadays it is easy for an LLM to generate text, so our understanding is that less text with more meaning is better. Please understand this concreteness and compaction of the text as respect for the reader: text is cheap now, and any reader can be easily flooded by AI-generated text.

> Lo bueno si breve, dos veces bueno
>
> - _Baltasar Gracián_

The application can be accessed live at https://recome.rtom.eu/ with the user `im` and the password `hungry`.

## Authors

- Andrés Frontera Sureda
- Bartomeu Miró Mateu

## Video

[![Watch the video](recome-video-thumbnail.jpg)](https://github.com/uib-gin3/adiu-recome/releases/download/v1.0-demo/recome-video.mp4)

https://github.com/uib-gin3/adiu-recome/releases/download/v1.0-demo/recome-video.mp4

[![Watch the video](recome-video-thumbnail.jpg)](https://github.com/uib-gin3/adiu-recome/blob/main/recome-video.mp4)

## Description

ReCome keeps your recipes, the food you have at home and the menu of the week. From the menu it builds a shopping list, and a dashboard compares the week against balanced-diet criteria. The interface is written in Catalan, Spanish and English, and it is strictly black and white for convenience, aesthetics and simplicity. The idea is to use it with a Kindle or an e-ink-like device stuck to the fridge; that way it is easy to see the recipes or the menu.

The application follows the MVC paradigm with a small code base and server-rendered templates, in a restful spirit. The classes in `app` are the models. Each page inside `www` is the controller of one resource and its own template below, sharing the layout that lives in `app` next to the models. A GET request reads the list or the form; a POST request writes and redirects back. The menu grid and the dashboard ask for their data with the Fetch API and keep the JavaScript to the minimum that the practice requires.



## Technologies

- HTML, CSS and PHP-rendered templates on the server
- Vanilla JavaScript only where it is needed, the menu grid and the dashboard
- Fetch API for the JSON of the menu and the dashboard
- PHP 8 with PDO and MySQL
- Highcharts with its accessibility module for the dashboard

For comfort, the application has been deployed using Docker, but it can be deployed easily into XAMPP with:

1. Copy the contents of `www/` into a folder inside `htdocs`, for example `htdocs/recome`.
2. Open `www/app/config.php` and change the host to `localhost`. Set the user to `root` and leave an empty password, or create the `recome` user yourself.
3. Import `db/init.sql` into phpMyAdmin.
4. Open `http://localhost/recome` in your browser.


## Project Structure

```
www/                                web root, mounted into the web container
  index.php                         the weekly menu with the summary squares
  ingredients.php, recipes.php      GET shows the list or the form, POST writes
  pantry.php, shopping-list.php     and redirects, one file per resource
  dashboard.php                     three Highcharts visualizations and the filter
  about.php                         the meaning of the name and the purpose of the app
  app/header.php, app/footer.php      shared layout with the details navigation
  lang/ca.php, lang/es.php, lang/en.php  interface texts, one file per language
  app/session.php                   session, language, flash message, escaping
  app/*.php                         models, one class per entity, PDO prepared statements
  api/dashboard.php, api/menu.php   JSON endpoints used with the Fetch API
  css/style.css, js/*.js            stylesheet and the small scripts
db/init.sql                         schema, units, criteria and example data
data/                               MySQL data of the bind mount, kept out of git
Dockerfile, docker-compose.yml      runtime with two containers
```

The navigation groups the sections with native `details` elements. Each group unfolds only when it is clicked and shows the list entry and the add entry of the section.

## How to run it with Docker

```
docker compose up --build
```

Open `http://localhost:8080` in your browser. The first start-up imports `db/init.sql` automatically, so the database is ready with example data.

The MySQL data lives in the `data/` folder of the project because it is a bind mount. Deleting that folder and starting the containers again gives a fresh database imported from `db/init.sql`.

## Languages

The three links CA, ES and EN in the header change the interface language. The choice is kept in the session and every page is rendered again in that language, so the `lang` attribute of the document always matches the text. The data itself, like ingredient and recipe names, stays in the language it was typed in.


## Accessibility

- Semantic HTML with one heading per level
- Labels on every field and table captions
- Black on white with high contrast, no color anywhere (e-ink friendly)
- Visible keyboard focus, native buttons, links and inputs only
- Charts use the Highcharts accessibility module with descriptions
- The pages that need JavaScript announce it politely with `noscript` (some of us like to block JavaScript ;))


## AI Usage

AI has been used to:

- Generate the translations in the three languages and correct the texts
- Generate demo data for the ingredients, recipes and default data.
- Simplify code structures and clean the code
- Research information (nowadays even Google forces AI on you in the search)
- Help understanding how to use Highcharts and polish them to make them beautiful!
- Help with the integration of the data between the database and Highcharts

The models that have been used for these tasks are:

- Gemini 4 Hydrogen and Neon over the web.
- GLM 5.3 Flash via OpenCode.


## License

ReCome is free software under the GNU Affero General Public License v3. The full text is in the `LICENSE` file of the repository, and the footer of every page links back to the source code, as that license requires when the application is offered over a network. The address of the repository is `https://github.com/uib-gin3/adiu-recome` and can be overridden with the `RECOME_SOURCE_URL` environment variable.
