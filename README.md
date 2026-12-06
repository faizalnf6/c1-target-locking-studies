# Target Locking Studies

A simple educational / research catalog web application built in classic **CodeIgniter 3 style** (compatible with the structure of repositories such as kidino/CodeIgniter-1 which is CI 3.0-dev era).

## Topic
**Target Locking Studies** covers research on techniques and human performance related to locking onto / selecting targets, including:

- Moving target selection in HCI (Comet Tails, Target Lock techniques)
- Gaze / eye-tracking assisted target locking
- Expert vs novice "target locking" strategies in surgery and aviation
- Military / air combat target designation
- Gaming applications of gaze-enabled target locking

## Features
- Home page with overview of the field
- Catalog of key studies with summaries
- Filter by category (HCI, Gaze, Aviation/Military, Surgery, Gaming)
- Individual study detail pages
- Clean, responsive layout
- Classic CI3 MVC + Loader pattern

## How to run
1. Place this `application/` folder into a working CodeIgniter 3 installation (or the develop branch from the referenced repo).
2. Or use the included minimal front-controller in `public/index.php` for demonstration (requires PHP 7+ for modern hosts; original CI3 targeted PHP 5.2.4+).
3. Point your web server document root to the `public/` folder (recommended) or project root.

## Structure (classic CI style)
```
application/
  config/
  controllers/
  models/
  views/
  helpers/
  core/
public/
  index.php          # front controller
assets/
  css/ js/ img/
```

## Note on "CodeIgniter 1"
The repository previously discussed (kidino/CodeIgniter-1) is actually a CI 3.0-dev snapshot, not the original 2006 CodeIgniter 1.x. This project follows that classic CI3 architecture (super-object, `$this->load`, no namespaces).
