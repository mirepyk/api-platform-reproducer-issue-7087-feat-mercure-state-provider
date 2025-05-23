# Mercure State Provider Issue Demo

This demo reproduces the issue described in [api-platform/core#7087](https://github.com/api-platform/core/issues/7087).

In a nutshell:
When an entity has a custom state provider that adds computed fields, Mercure updates don't include those.

## Quick Start

### 0. clone this repository
```bash
git clone git@github.com:mirepyk/api-platform-reproducer-issue-7087-feat-mercure-state-provider.git mirepyk-apip-7087-reproducer
cd mirepyk-apip-7087-reproducer
```

### 1. Build & start the application 
```bash
docker compose up -d
```

### 2. Run migrations via Docker
```bash
docker compose exec -it php bin/console doctrine:migrations:migrate 
```

### 3. Open the demo page
1. Visit http://localhost/reproducer.html
2. Click on "Create Greeting" to trigger a mercure update

## Issue

Without the fix, we get :

```json
{
  [...],
  "providerComputedField": "provider was not called - default value not replaced by provider",
}
```
![Not fixed screenshot](screenshot_issue_notfixed.jpg)

With the fix, we should get :

```json
{
  [...],
  "providerComputedField": "state provider was called !",
  [...],
}
```

![issue_fixed screenshot](screenshot_issue_fixed.jpg)

Now install a fix and click the button again.

## The Fix

### Option A

You can replace the vendor by the fix branch

```bash
cd api/vendor/api-platform/
mv core backup-core
git clone --branch feat/7087-mercure-use-state-provider git@github.com:mirepyk/api-platform-core.git core

# clear cache. Assuming docker is still running :
docker compose exec -it php php bin/console cache:clear
```

### Option B

You may want to keep your current vendor core, then you can just copy the fixed files over :
- `doctrine_odm_mercure_publisher.xml`
- `doctrine_orm_mercure_publisher.xml`
- `PublishMercureUpdatesListener.php`

For example, from the dir containing this README, this should work :
```bash
# clone the fix branch
git clone --branch feat/7087-mercure-use-state-provider git@github.com:mirepyk/api-platform-core.git fix_worktree
# overwrite local vendor
cp -v fix_worktree/src/Symfony/Doctrine/EventListener/PublishMercureUpdatesListener.php api/vendor/api-platform/core/src/Symfony/Doctrine/EventListener/PublishMercureUpdatesListener.php
cp -v fix_worktree/src/Symfony/Bundle/Resources/config/doctrine_orm_mercure_publisher.xml api/vendor/api-platform/core/src/Symfony/Bundle/Resources/config/doctrine_orm_mercure_publisher.xml
cp -v fix_worktree/src/Symfony/Bundle/Resources/config/doctrine_odm_mercure_publisher.xml api/vendor/api-platform/core/src/Symfony/Bundle/Resources/config/doctrine_odm_mercure_publisher.xml

```


