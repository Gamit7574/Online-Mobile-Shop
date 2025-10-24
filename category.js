function handleClick(category) {
  window.location.href = 'category_view.php?name=' + category;
}

function handleClick(category) {
    const encoded = encodeURIComponent(category);
    window.location.href = 'category_view.php?name=' + encoded;
  }