# Maxcode_ExportSelectAll

Magento 2 (2.4.4 → 2.4.8) : ajoute **Tout exclure**, **Tout inclure** et **Inverser la sélection**
à la grille des attributs de *Système > Données > Exporter*.

Usage type : « Tout exclure », puis décocher les quelques attributs à exporter.

## Installation

```bash
# via composer (dépôt privé)
composer require maxcode/module-export-select-all
# ou copie dans app/code/Maxcode/ExportSelectAll
bin/magento module:enable Maxcode_ExportSelectAll
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy fr_FR en_US -a adminhtml
bin/magento cache:flush
```

Aucun schéma, aucune configuration. Licence propriétaire — voir `LICENSE`.
