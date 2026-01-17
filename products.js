Papa.parse("products.csv", {
  download: true,
  header: true,
  complete: function(results) {
    console.log(results.data); // Display or process in HTML
  }
});
