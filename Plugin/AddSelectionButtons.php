<?php
/**
 * @author    eBusiness360 – Maxime LESGUILLIER aka Maxcode
 * @copyright Copyright © 2026 eBusiness360 – Maxime LESGUILLIER aka Maxcode. Tous droits réservés.
 * @license   Licence propriétaire — voir le fichier LICENSE
 * @package   Maxcode_ExportSelectAll
 */
declare(strict_types=1);

namespace Maxcode\ExportSelectAll\Plugin;

use Magento\Backend\Block\Widget\Button;
use Magento\ImportExport\Block\Adminhtml\Export\Filter;

/**
 * Ajoute « Tout exclure », « Tout inclure » et « Inverser » à côté des boutons
 * Chercher / Réinitialiser de la grille des attributs d'export.
 *
 * Les boutons font partie du HTML de la grille : ils sont redessinés à chaque
 * rechargement AJAX (changement d'entité, recherche), sans doublon.
 */
class AddSelectionButtons
{
    private const ACTIONS = [
        'all'    => 'Exclude All',
        'none'   => 'Include All',
        'invert' => 'Invert Selection',
    ];

    public function afterGetMainButtonsHtml(Filter $subject, string $result): string
    {
        $layout = $subject->getLayout();
        $html = '';
        foreach (self::ACTIONS as $action => $label) {
            $html .= $layout->createBlock(Button::class, '', ['data' => [
                'label'          => __($label),
                'type'           => 'button',
                'class'          => 'action-secondary maxcode-export-skip',
                'data_attribute' => ['maxcode-export-skip' => $action],
            ]])->toHtml();
        }

        return $result . $html;
    }
}
