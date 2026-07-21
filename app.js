function navigateTo(page) {
    var url = new URL(window.location.href);
    url.searchParams.set('page', page);
    url.searchParams.delete('print');
    window.location.href = url.pathname + url.search;
}

window.addEventListener('load', function () {
    if (document.body.dataset.printView === '1') {
        window.print();
    }
});
