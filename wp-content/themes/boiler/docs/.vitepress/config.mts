import { defineConfig } from 'vitepress'

export default defineConfig({
  title: 'Boilerplate Theme',
  description: 'Developer documentation for dFree\'s WordPress theme boilerplate',
  base: '/',
  themeConfig: {
    nav: [
      { text: 'Guide', link: '/getting-started' },
      { text: 'Architecture', link: '/architecture' },
    ],
    sidebar: [
      {
        text: 'Introduction',
        items: [
          { text: 'Getting Started', link: '/getting-started' },
          { text: 'Architecture', link: '/architecture' },
        ]
      },
      {
        text: 'Core Systems',
        items: [
          { text: 'Blocks', link: '/blocks' },
          { text: 'Block Editor (WP 7.x / ACF v3)', link: '/block-editor' },
          { text: 'Block Organization', link: '/block-organization' },
          { text: 'Components', link: '/components' },
          { text: 'Singles (CPT Sections)', link: '/singles' },
        ]
      },
      {
        text: 'Conventions',
        items: [
          { text: 'SCSS Conventions', link: '/scss-conventions' },
          { text: 'ACF Field Groups', link: '/acf-field-groups' },
        ]
      },
      {
        text: 'Under the Hood',
        items: [
          { text: 'Fonts', link: '/fonts' },
          { text: 'Analytics', link: '/analytics' },
          { text: 'Redirects', link: '/redirects' },
        ]
      }
    ],
    search: {
      provider: 'local'
    },
    outline: {
      level: [2, 3]
    }
  }
})
