# supersite

A simple CMS website engine written in PHP.

It uses [Parsedown](https://parsedown.org/).

## Installation

You can clone the repository in `/var/www/html/` direcotry in preferred subdirectory.
```
git clone https://github.com/dawidg81/supersite
```
Give it permissions.
```
sudo chown -R www-data:www-data /var/www/html/supersite
```
Make sure that PHP is installed.

## Usage

You put markdown documents in `docs/` directory. The index.php file reads them and gives a sitemap of
the `docs/` directory. For information on how to use Markdown, head over to [Markdown Guide](https://www.markdownguide.org/).
