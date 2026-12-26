<details class="<?= $block->dropdownClass() ?>"<?= $block->hasAriaExpanded() ? ' aria-expanded="false"' : '' ?>>
  <summary><?= $block->text() ?></summary>
  <?php // Pico CSS aligns the list to the right with dir="rtl". Each item has its own text direction and keeps the text alignment of the list. ?>
  <ul dir="rtl">
    <?php foreach ($block->items() as $item): ?>
    <li dir="auto" style="text-align: -webkit-match-parent; text-align: match-parent"><?= $item ?></li>
    <?php endforeach ?>
  </ul>
</details>
