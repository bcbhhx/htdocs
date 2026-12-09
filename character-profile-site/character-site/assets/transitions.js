/*
 * Cross-page transitions (progressive enhancement).
 *
 * The page-wide fade/slide is already handled in style.css with @view-transition.
 * This file adds the shared-element part: clicking a character card morphs it into
 * the profile portrait, and going back morphs the portrait into that card.
 *
 * It is loaded in <head> without defer on purpose: the pageswap/pagereveal
 * listeners must exist before the first paint of the new page.
 * Browsers without these events simply keep the normal page fade.
 */
(() => {
  const NAME = 'character-art';
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

  function characterSlug(url) {
    try {
      const parsed = new URL(url, location.href);
      return parsed.pathname.endsWith('character.php') ? parsed.searchParams.get('c') : null;
    } catch (error) {
      return null;
    }
  }

  function isIndex(url) {
    try {
      const path = new URL(url, location.href).pathname;
      return path.endsWith('index.php') || path.endsWith('/');
    } catch (error) {
      return false;
    }
  }

  function findCardFrame(slug) {
    if (!slug || !/^[a-z0-9-]+$/.test(slug)) return null;
    const link = document.querySelector('.char-card[href="character.php?c=' + slug + '"]');
    const frame = link ? link.closest('.char-card-frame') : null;
    // Hidden (filtered-out) cards have no box, so they cannot be a transition target.
    return frame && frame.offsetParent !== null ? frame : null;
  }

  /** Give one element the shared name for the length of the transition. */
  function nameElement(element, transition) {
    if (!element) return;
    element.style.viewTransitionName = NAME;
    transition.finished.finally(() => {
      element.style.viewTransitionName = '';
    });
  }

  /** Keep a page's own entrance animation from hiding the morph target. */
  function skipEntrance(element) {
    if (element) element.style.animation = 'none';
  }

  // Leaving a page: name the element the user is leaving from.
  window.addEventListener('pageswap', (event) => {
    if (!event.viewTransition || !event.activation || reduceMotion.matches) return;

    const fromUrl = event.activation.from && event.activation.from.url;
    const toUrl = event.activation.entry && event.activation.entry.url;
    if (!fromUrl || !toUrl) return;

    if (isIndex(fromUrl) && characterSlug(toUrl)) {
      nameElement(findCardFrame(characterSlug(toUrl)), event.viewTransition);
    } else if (characterSlug(fromUrl) && isIndex(toUrl)) {
      nameElement(document.querySelector('.portrait'), event.viewTransition);
    }
  });

  // Arriving on a page: name the matching element before the first frame.
  window.addEventListener('pagereveal', (event) => {
    if (!event.viewTransition || reduceMotion.matches) return;

    const activation = window.navigation && window.navigation.activation;
    if (!activation || !activation.from || !activation.entry) return;

    const fromUrl = activation.from.url;
    const toUrl = activation.entry.url;

    if (characterSlug(toUrl) && isIndex(fromUrl)) {
      const portrait = document.querySelector('.portrait');
      skipEntrance(portrait);
      nameElement(portrait, event.viewTransition);
    } else if (isIndex(toUrl) && characterSlug(fromUrl)) {
      const frame = findCardFrame(characterSlug(fromUrl));
      if (frame) skipEntrance(frame.closest('.character-item'));
      nameElement(frame, event.viewTransition);
    }
  });
})();
