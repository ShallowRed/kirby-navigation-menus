<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page->title() ?></title>
  <style>
    nav {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
    }

    nav ul {
      display: flex;
      gap: 1rem;
      padding: 0;
      list-style: none;
    }

    .nav-toggle-input {
      position: absolute;
      width: 1px;
      height: 1px;
      margin: -1px;
      clip-path: inset(50%);
      overflow: hidden;
    }

    .nav-toggler {
      padding: 0.5rem;
      color: inherit;
      font: inherit;
      background: none;
      border: 0;
      cursor: pointer;
    }

    .nav-toggle-input:focus-visible + nav .nav-toggler,
    .nav-toggler:focus-visible {
      outline: 2px solid;
    }

    .nav-toggle-input:checked + nav .nav-toggler__closed,
    .nav-toggle-input:not(:checked) + nav .nav-toggler__open {
      display: none;
    }

    @media (width <= 768px) {
      .nav-items {
        flex-basis: 100%;
        flex-direction: column;
      }

      .nav-toggle-input:not(:checked) + nav .nav-items {
        display: none;
      }
    }

    @media (width > 768px) {
      .nav-toggle-input,
      .nav-togglers {
        display: none;
      }
    }
  </style>
</head>
<body>
  <header><?= $site->primaryNavigation()->toBlocks() ?></header>
  <main><h1><?= $page->title() ?></h1></main>
</body>
</html>
