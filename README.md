# Vyhledání informací o produktu

Toto je moje řešení zadaného úkolu. Snažil jsem se ho pojmout jednoduše, ale tak, aby bylo vidět rozdělení odpovědností a aby šly jednotlivé části později vyměnit bez přepisování controlleru.

## Základní myšlenka

Controller jsem nechal co nejtenčí. Jeho úkolem je přijmout ID produktu, zavolat službu a vrátit výsledek jako JSON.

Samotné workflow je ve službě `ProductDetailService`:

- nejdřív zkusí najít produkt v cache,
- když v cache není, načte ho přes repository,
- výsledek uloží do cache,
- zvýší počítadlo dotazů na daný produkt,
- vrátí data produktu controlleru.

## Přepínání zdroje dat

Rozdíl mezi ElasticSearch a MySQL jsem schoval za `ProductRepositoryInterface`. Controller ani služba díky tomu neřeší, odkud data fyzicky přichází.

V běžném režimu může konfigurace použít ElasticSearch:

```php
new ProductDetailService(
    new ElasticSearchProductRepository($elasticDriver),
    $cache,
    $counter
);
```

Když bude potřeba přepnout na MySQL, vymění se jen repository:

```php
new ProductDetailService(
    new MySqlProductRepository($mysqlDriver),
    $cache,
    $counter
);
```

Zbytek aplikace zůstane stejný.

## Cache a počítadlo

Cache jsem udělal přes `ProductCacheInterface`. Aktuální implementace `FileProductCache` ukládá každý produkt jako JSON soubor. Název souboru je vytvořený přes `sha1()` z ID produktu, aby ID nemohlo přímo ovlivnit cestu k souboru.

Počítání dotazů je přes `ProductRequestCounterInterface`. Implementace `FileProductRequestCounter` ukládá jednoduchou mapu `ID produktu => počet dotazů` do JSON souboru. Při zápisu používám `flock()`, aby se při více souběžných requestech zápisy nepřepisovaly mezi sebou.

## Spuštění ukázky

```bash
composer dump-autoload
php examples/demo.php 123
```

Ukázka používá jednoduchý anonymní driver, protože reálné ElasticSearch/MySQL drivery jsou podle zadání dodané frameworkem.

Test workflow jde spustit přes:

```bash
composer test
```

## Poznámky

- Pro zadání jsem použil file cache, ale v produkci s velkou zátěží by dávalo smysl použít například Redis.
- Počítadlo přes soubor je jednoduché řešení pro začátek. Pokud by aplikace běžela na více serverech, lepší by byla databáze, Redis nebo fronta.
- Cache je podle zadání nekonečná, proto jsem neřešil invalidaci ani TTL.
- Cílem nebylo udělat kompletní framework, ale ukázat rozumné rozdělení odpovědností a možnost budoucí výměny technologií.
