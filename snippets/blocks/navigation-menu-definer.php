<?php
/**
 * Navigation Menu Definer Block Snippet
 *
 * The menu is toggled in CSS by the checkbox, placed before the nav element to enable sibling selectors.
 * assets/menu-toggle.js replaces the label with a button.
 */
?>
<?php if ($block->hasNavToggler()): ?>
    <input <?= attr($block->navToggleInputAttrs()) ?>>
<?php endif ?>

<<?= $block->wrapper() ?> <?= attr($block->navAttrs()) ?>>
    <?php if ($block->content()->brand()->isNotEmpty()): ?>
        <ul class="nav-brand">
            <li>
                <?php if ($block->shouldBrandBeLinked()): ?>
                    <a <?= attr($block->getBrandLinkAttrs()) ?>>
                        <?= $block->content()->brand()->toBlocks() ?>
                    </a>
                <?php else: ?>
                    <?= $block->content()->brand()->toBlocks() ?>
                <?php endif ?>
            </li>
        </ul>
    <?php endif ?>

    <?php if ($block->hasNavToggler()): ?>
        <ul class="nav-togglers">
            <li>
                <label <?= attr($block->navToggleLabelAttrs()) ?>>
                    <span class="nav-toggler__closed">
                        <?= $block->menuIconClosed() ?>
                    </span>
                    <span class="nav-toggler__open">
                        <?= $block->menuIconOpen() ?>
                    </span>
                </label>
                <?= js(kirby()->plugin('shallowred/navigation-menus')->asset('menu-toggle.js')->url(), ['type' => 'module']) ?>
            </li>
        </ul>
    <?php endif ?>

    <ul class="nav-items" id="<?= $block->getUniqueNavId() ?>">
        <?php foreach ($block->items() as $item): ?>
            <li><?= $item ?></li>
        <?php endforeach ?>
    </ul>
</<?= $block->wrapper() ?>>
