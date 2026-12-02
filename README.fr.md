<div align="center">

[English](README.md) · **Français**

# Maxcode Export Select All pour Magento 2

**Excluez, incluez ou inversez tous les attributs de l'écran d'export de Magento en un clic. Gratuit, sans surcharge du cœur, rien à configurer.**

![Licence : CLUF gratuit](https://img.shields.io/badge/licence-CLUF%20gratuit-1E4FA3)
![Magento 2.4](https://img.shields.io/badge/Magento-2.4.x-F26322)
![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4)
![Packagist](https://img.shields.io/packagist/v/maxcode/module-export-select-all?color=0F1E4D)

</div>

## Le problème

La grille des attributs de **Système > Données > Exporter** liste tous les attributs avec une case
*Exclure*, toutes décochées. Pour n'exporter que quelques colonnes, il faut cocher des dizaines de cases une à une.

## Ce que fait le module

- Ajoute **Tout exclure**, **Tout inclure** et **Inverser la sélection** à côté de *Chercher* et *Réinitialiser le filtre*.
- Usage type : cliquer sur *Tout exclure*, puis décocher les quelques attributs à exporter.
- Les boutons suivent la grille quand elle se recharge après un filtre ou une recherche.
- **Sans surcharge du cœur, sans configuration, sans table.** Un plugin et un petit script sur la page d'export.
- **Traduit** en français et en anglais.

## Installation

```bash
composer require maxcode/module-export-select-all
bin/magento module:enable Maxcode_ExportSelectAll
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy -f
bin/magento cache:flush
```

Le déploiement des fichiers statiques sert uniquement au petit script de la page d'export. Si les boutons
n'apparaissent pas sur un serveur avec OPcache, purgez aussi l'OPcache de PHP.

Prérequis : Magento Open Source ou Adobe Commerce 2.4.4 ou plus récent, PHP 8.1 ou plus récent.
Testé jusqu'à Magento Open Source 2.4.8.

## Pour les développeurs

| Élément | Rôle |
|---|---|
| `Plugin/AddSelectionButtons` | `afterGetMainButtonsHtml` sur `Magento\ImportExport\Block\Adminhtml\Export\Filter` : ajoute les trois boutons au HTML de la grille |
| `view/adminhtml/web/js/select-all.js` | gestionnaire de clic délégué sur le document : coche ou décoche les cases `skip_attr[]` |
| `view/adminhtml/layout/adminhtml_export_index.xml`, `templates/init.phtml` | charge le script sur la page d'export |

Les boutons font partie du HTML de la grille, que Magento recharge en AJAX : c'est pourquoi le gestionnaire
est délégué et non attaché aux boutons.

## Licence et support

Gratuit pour un nombre illimité d'installations Magento que vous possédez ou exploitez. Vous recevez
l'intégralité du code source et pouvez l'adapter à vos besoins ; la redistribution n'est pas autorisée.
Voir [LICENSE](LICENSE) (CLUF des modules gratuits).

Fourni en l'état, **sans engagement de support ni de mises à jour**. Pour toute question et pour les
prestations payantes : [ebusiness360.fr](https://www.ebusiness360.fr/contact/).
