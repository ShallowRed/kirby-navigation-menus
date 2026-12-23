// The checkbox opens the menu through CSS and works without JavaScript.
// A button takes its place in the tab order, to support Enter and to announce the expanded state.
for (const label of document.querySelectorAll('label[data-toggle="navigation"]')) {
  const checkbox = label.control;
  if (!checkbox) continue;

  const button = document.createElement('button');
  button.type = 'button';
  button.className = label.className;
  Object.assign(button.dataset, label.dataset);
  for (const name of ['aria-label', 'aria-controls']) {
    if (checkbox.hasAttribute(name)) button.setAttribute(name, checkbox.getAttribute(name));
  }
  button.append(...label.childNodes);

  const syncState = () => button.setAttribute('aria-expanded', String(checkbox.checked));
  button.addEventListener('click', () => checkbox.click());
  checkbox.addEventListener('change', syncState);
  syncState();

  checkbox.tabIndex = -1;
  checkbox.setAttribute('aria-hidden', 'true');
  label.replaceWith(button);
}
