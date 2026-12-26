import { defineConfig, devices } from '@playwright/test';

export default defineConfig({
  testDir: './tests/e2e',
  forbidOnly: !!process.env.CI,
  use: {
    baseURL: 'http://localhost:8010',
  },
  projects: [
    {
      name: 'chromium',
      use: { ...devices['Desktop Chrome'] },
    },
  ],
  webServer: {
    command: 'cd demo && php -S localhost:8010 vendor/getkirby/cms/router.php',
    url: 'http://localhost:8010',
    reuseExistingServer: !process.env.CI,
    stderr: 'ignore',
  },
});
