import { expect, test } from '@playwright/test';

const phone = { width: 390, height: 844 };

test.describe('on a phone', () => {
  test.use({ viewport: phone });

  test('the button is the only control and leads into the open menu', async ({ page }) => {
    await page.goto('/');
    const toggler = page.getByRole('button', { name: 'Navigation menu', expanded: false });
    const items = page.locator('.nav-items');

    await expect(page.getByRole('checkbox')).toHaveCount(0);
    await page.keyboard.press('Tab');
    await expect(toggler).toBeFocused();
    await expect(items).toBeHidden();

    for (const key of ['Enter', 'Space']) {
      await page.keyboard.press(key);
      await expect(page.getByRole('button', { expanded: true })).toBeFocused();
      await expect(items).toBeVisible();

      await page.keyboard.press(key);
      await expect(toggler).toBeFocused();
      await expect(items).toBeHidden();
    }

    await page.keyboard.press('Enter');
    await page.keyboard.press('Tab');
    await expect(page.getByRole('link', { name: 'Services' })).toBeFocused();
  });

  test('a click toggles the menu', async ({ page }) => {
    await page.goto('/');
    await page.getByRole('button', { expanded: false }).click();
    await expect(page.locator('.nav-items')).toBeVisible();
    await page.getByRole('button', { expanded: true }).click();
    await expect(page.locator('.nav-items')).toBeHidden();
  });
});

test.describe('on a phone without JavaScript', () => {
  test.use({ viewport: phone, javaScriptEnabled: false });

  test('the checkbox toggles the menu', async ({ page }) => {
    await page.goto('/');
    await page.keyboard.press('Tab');
    await expect(page.getByRole('checkbox', { name: 'Navigation menu' })).toBeFocused();
    await page.keyboard.press('Space');
    await expect(page.locator('.nav-items')).toBeVisible();
    await page.locator('.nav-toggler').click();
    await expect(page.locator('.nav-items')).toBeHidden();
  });
});

test('Tab goes straight to the menu on a desktop', async ({ page }) => {
  await page.goto('/');
  await page.keyboard.press('Tab');
  await expect(page.getByRole('link', { name: 'Services' })).toBeFocused();
});
