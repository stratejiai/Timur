# Timur
Timurun deposu

## DDYAS Local Test Commands

```bash
# syntax
for f in $(rg --files -g '*.php'); do php -l "$f" || exit 1; done

# phpunit (requires phpunit to be installed in environment)
phpunit -c phpunit.xml.dist
```
