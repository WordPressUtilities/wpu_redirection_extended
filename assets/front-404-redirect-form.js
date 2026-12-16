/* Front 404 modal: filter existing URIs as the user types, default scored suggestions when the search is empty */
(function() {
    var modal = document.getElementById('wpu-redir-ext-404-modal');
    var poolEl = document.getElementById('wpu-redir-ext-404-pool');
    if (!modal || !poolEl) {
        return;
    }
    var target = modal.querySelector('[name=target]');
    var search = modal.querySelector('.wpu-redir-ext-404__search');
    var list = modal.querySelector('.wpu-redir-ext-404__results');
    var label = modal.querySelector('.wpu-redir-ext-404__label');
    var defaults = Array.prototype.slice.call(list.children);
    var defaultLabel = label.textContent;
    var maxResults = 10;

    function normalize(str) {
        return str.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
    }

    var pool = JSON.parse(poolEl.textContent).map(function(uri) {
        return {
            uri: uri,
            key: normalize(uri)
        };
    });

    function createButton(uri) {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'wpu-redir-ext-404__suggestion';
        button.setAttribute('data-target', modal.dataset.home + uri);
        button.textContent = uri;
        return button;
    }

    /* Every word must appear in the URI, shortest URIs first */
    function render() {
        var words = normalize(search.value).split(/[\s\/-]+/).filter(Boolean);
        list.textContent = '';

        if (!words.length) {
            label.textContent = defaultLabel;
            label.hidden = !defaults.length;
            defaults.forEach(function(button) {
                list.appendChild(button);
            });
            return;
        }

        label.textContent = modal.dataset.labelResults;
        label.hidden = false;
        var matches = pool.filter(function(item) {
            return words.every(function(word) {
                return item.key.indexOf(word) !== -1;
            });
        }).sort(function(a, b) {
            return a.uri.length - b.uri.length;
        }).slice(0, maxResults);

        if (!matches.length) {
            var empty = document.createElement('div');
            empty.className = 'wpu-redir-ext-404__empty';
            empty.textContent = modal.dataset.noResults;
            list.appendChild(empty);
            return;
        }
        matches.forEach(function(item) {
            list.appendChild(createButton(item.uri));
        });
    }

    function pick(button) {
        target.value = button.getAttribute('data-target');
        target.focus();
    }

    list.addEventListener('click', function(e) {
        var button = e.target.closest('.wpu-redir-ext-404__suggestion');
        if (button) {
            pick(button);
        }
    });
    search.addEventListener('input', render);
    /* Enter picks the first result instead of submitting the form */
    search.addEventListener('keydown', function(e) {
        if (e.key !== 'Enter') {
            return;
        }
        e.preventDefault();
        var first = list.querySelector('.wpu-redir-ext-404__suggestion');
        if (first) {
            pick(first);
        }
    });
    render();
})();
