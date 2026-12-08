document.addEventListener('DOMContentLoaded', function () {
    // Automatically submit filters when their values change.
    const filterForm = document.getElementById('catalogFilters');

    if (filterForm) {
        document.querySelectorAll(
            'input[form="catalogFilters"], select[form="catalogFilters"]'
        ).forEach(function (element) {

            element.addEventListener('change', function () {
                filterForm.submit();
            });

        });
    }

    // Expand the category list.
    const seeMoreButton = document.getElementById('seeMoreCategories');

    if (seeMoreButton) {
        seeMoreButton.addEventListener('click', function () {

            document.querySelectorAll('.category-hidden').forEach(function (item) {
                item.classList.remove('category-hidden');
            });

            seeMoreButton.style.display = 'none';
        });
    }

    // Reveal the remaining product cards.
    const loadMoreButton = document.getElementById('loadMoreProducts');

    if (loadMoreButton) {
        loadMoreButton.addEventListener('click', function () {

            document.querySelectorAll('.product-hidden').forEach(function (product) {
                product.classList.remove('product-hidden');
            });

            loadMoreButton.style.display = 'none';
        });
    }

});