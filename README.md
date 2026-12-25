# Quiet Users for EspoCRM

Integrations that work through an API user can flood everyone with notifications. This extension adds a **Quiet** checkbox to users. Notifications caused by a quiet user are still created, but already read: no badge, no notification email, and the history stays complete.

## Install

1. Download the zip from the releases, then *Administration > Extensions*. Requires EspoCRM 10.1 or later. No core file is changed.
2. Add the **Quiet** field to the user layout: *Administration > Layout Manager > Users > Detail* (and *API User* detail if you have it).
3. Check it on the users you want to silence. Only admins can see and change it.

## Build

`sh build.sh` creates `build/quiet-users-<version>.zip`.
