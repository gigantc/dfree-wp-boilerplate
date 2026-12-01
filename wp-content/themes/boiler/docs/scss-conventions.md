# SCSS Conventions

Always SCSS. No Tailwind, no CSS-in-JS, no inline styles.

## Structure

- `src/scss/_variables.scss` holds every token and mixin; `_base.scss` holds element typography.
- Block, component and single styles sit next to their template as `_name.scss` and are picked up automatically.
- Always `@use`, always namespaced, with the clean path: `@use 'src/scss/variables' as v;`

## File template

```scss
//////////////////////////////////////
// Block Name

//imports
@use 'src/scss/variables' as v;

.block-name{
  position:relative;
  background-color:v.$light-gray;
  width:100%;
  padding:64px 0px;

  .container{
    h2{ color:v.$primary; }
  }

  @include v.breakpoint(v.$bp-md){
    padding:40px 0px;
  }
}

//admin display overrides
.wp-admin{
  .block-name{
    // admin-specific tweaks
  }
}
```

## Formatting

- No space after `:` and none before `{`. Short rules can sit on one line.
- `0px`, not `0`. Spell out spacing: `margin:0px 0px 60px 0px`.
- Nest in DOM order, shallow.
- Banner comment at the top, then `//imports`, and the `//admin display overrides` section at the bottom of every block.
- Breakpoints sit inside the rule they modify. The theme is desktop-first (`breakpoint` is a max-width query).
- Never hand-write vendor prefixes; Autoprefixer adds them.

## Tokens

No raw hex, rgba, font-family or breakpoint values in block styles. Use a token, or add one to `_variables.scss` first. For tints, use `rgba(v.$token, 0.3)`.

## Typography

Never declare font properties in block SCSS. Text styles inherit from `_base.scss`; blocks set `color`, `margin`, `padding` and layout only. To get a different size, change the HTML element to the heading level whose base style matches:

| Element | Size |
|---|---|
| `h1` | 6.4rem |
| `h2` | 4.0rem |
| `h3` | 3.0rem |
| `h4` | 2.0rem |
| `h5` | 1.6rem |
| `h6` | 1.8rem |
| `p` | 16px |

If a font declaration is unavoidable, use the shorthand: `font:400 18px/normal v.$font-stack;`

## Padding and container

Padding goes on the root block class, never on `.container`. `.container` is global (from `_base.scss`) and is used only as a scope wrapper for targeting children.

## Animation

CSS first. Animate only `transform`, `opacity` and `clip-path`, and respect `prefers-reduced-motion`. Use GSAP only when it earns its weight.
