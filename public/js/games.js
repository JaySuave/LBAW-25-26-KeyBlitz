document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('game-filter-form');
  if (!form) return;

  const resultsContainer = document.getElementById('game-results');
  const paginationContainer = document.getElementById('game-pagination');
  const countLabel = document.getElementById('game-results-count');
  const clearButton = document.getElementById('game-filter-clear');
  let autoFetchTimeout;

  const fetchGames = async (targetUrl) => {
    if (!targetUrl) return;

    try {
      const response = await fetch(targetUrl, {
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json',
        },
      });

      if (!response.ok) {
        throw new Error('Unable to fetch games');
      }

      const data = await response.json();
      if (resultsContainer) resultsContainer.innerHTML = data.html;
      if (paginationContainer) paginationContainer.innerHTML = data.pagination;
      if (countLabel) countLabel.textContent = `${data.total} games found`;

      window.history.replaceState({}, '', targetUrl);
    } catch (error) {
      console.error(error);
      if (resultsContainer) {
        resultsContainer.innerHTML = '<div class="alert alert-danger">Could not load games. Please try again.</div>';
      }
    }
  };

  const buildUrlWithParams = () => {
    const baseUrl = form.getAttribute('action');
    const formData = new FormData(form);
    const query = new URLSearchParams(formData).toString();
    return query ? `${baseUrl}?${query}` : baseUrl;
  };

  const scheduleFetch = () => {
    clearTimeout(autoFetchTimeout);
    autoFetchTimeout = setTimeout(() => fetchGames(buildUrlWithParams()), 300);
  };

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    fetchGames(buildUrlWithParams());
  });

  clearButton?.addEventListener('click', (event) => {
    event.preventDefault();
    form.reset();
    fetchGames(form.getAttribute('action'));
  });

  paginationContainer?.addEventListener('click', (event) => {
    const link = event.target.closest('a');
    if (link && link.hasAttribute('href')) {
      event.preventDefault();
      fetchGames(link.getAttribute('href'));
    }
  });

  // Only auto-fetch when the search text input changes
  const searchInput = form.querySelector('input[name="search"]');
  if (searchInput) searchInput.addEventListener('input', scheduleFetch);
});
