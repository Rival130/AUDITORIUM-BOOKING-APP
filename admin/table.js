(function () {
    'use strict';

    var config = {
        book: {
            id: 'id_event',
            fields: ['id_event', 'title', 'responsavel', 'phone_nu', 'date', 'start', 'end', 'desk', 'status'],
            labels: { status: { accept: 'Confirmed', not_accept: 'Unconfirmed' } },
            editable: {
                title: 'text',
                responsavel: 'text',
                phone_nu: 'tel',
                date: 'date',
                start: 'time',
                end: 'time',
                desk: 'textarea',
                status: 'status'
            },
            columns: 11,
            actionPage: 'avizu_edit.php'
        },
        user: {
            id: 'id_user',
            fields: ['id_user', 'username', 'email', 'nivel'],
            labels: { nivel: { admin: 'Admin', normal: 'Normal' } },
            editable: { username: 'text', email: 'email', nivel: 'role' },
            columns: 6,
            actionPage: 'user_edit.php'
        }
    };

    var pageRoot = document.querySelector('[data-admin-table]');
    if (!pageRoot) return;

    var entity = pageRoot.dataset.adminTable;
    var tableConfig = config[entity];
    if (!tableConfig) return;

    var body = pageRoot.querySelector('[data-table-body]');
    var searchInput = pageRoot.querySelector('[data-table-search]');
    var tableWrap = pageRoot.querySelector('[data-table-scroll]');
    var loader = pageRoot.querySelector('[data-table-loader]');
    var sentinel = pageRoot.querySelector('[data-table-sentinel]');
    var endMarker = pageRoot.querySelector('[data-table-end]');
    var errorBox = pageRoot.querySelector('[data-table-error]');
    var retryButton = pageRoot.querySelector('[data-retry]');
    var notice = pageRoot.querySelector('[data-table-notice]');
    var resultCount = pageRoot.querySelector('[data-result-count]');
    var activeFilters = pageRoot.querySelector('[data-active-filters]');
    var bulkToolbar = pageRoot.querySelector('[data-bulk-toolbar]');
    var selectedCount = pageRoot.querySelector('[data-selected-count]');
    var selected = new Set();
    var rowsById = new Map();
    var offset = 0;
    var total = 0;
    var hasMore = true;
    var loading = false;
    var sort = tableConfig.id;
    var direction = 'desc';
    var controller = null;
    var searchTimer = null;
    var noticeTimer = null;
    var pageSize = 30;
    var activeEditor = null;

    function escapeRegExp(value) {
        return value.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    }

    function displayValue(field, value) {
        if (tableConfig.labels[field] && tableConfig.labels[field][value]) {
            return tableConfig.labels[field][value];
        }
        return value === null || value === undefined ? '' : String(value);
    }

    function highlightText(container, value) {
        var text = displayValue(container.dataset.field, value);
        var query = searchInput.value.trim();
        if (!query) {
            container.textContent = text;
            return;
        }
        var expression = new RegExp(escapeRegExp(query), 'ig');
        var lastIndex = 0;
        var match;
        while ((match = expression.exec(text)) !== null) {
            container.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
            var mark = document.createElement('mark');
            mark.textContent = match[0];
            container.appendChild(mark);
            lastIndex = match.index + match[0].length;
            if (!match[0].length) expression.lastIndex++;
        }
        container.appendChild(document.createTextNode(text.slice(lastIndex)));
    }

    function addCell(rowElement, row, field, editable) {
        var cell = document.createElement('td');
        if (editable) {
            cell.className = 'admin-editable-cell';
            cell.dataset.field = field;
            cell.tabIndex = 0;
            cell.setAttribute('aria-label', 'Edit ' + field.replace('_', ' '));
        }
        if (field === 'status' || field === 'nivel') {
            var badge = document.createElement('span');
            badge.className = 'badge ' + (field === 'status'
                ? (row[field] === 'accept' ? 'text-bg-success' : 'text-bg-warning')
                : (row[field] === 'admin' ? 'text-bg-success' : 'text-bg-primary'));
            badge.dataset.field = field;
            highlightText(badge, row[field]);
            cell.appendChild(badge);
        } else {
            var value = document.createElement('span');
            value.dataset.field = field;
            if (['id_event', 'id_user', 'date', 'start', 'end', 'phone_nu'].includes(field)) {
                cell.classList.add('text-nowrap');
            }
            highlightText(value, row[field]);
            cell.appendChild(value);
        }
        rowElement.appendChild(cell);
        return cell;
    }

    function makeActionLink(label, href, className) {
        var link = document.createElement('a');
        link.className = 'btn btn-sm ' + className;
        link.href = href;
        link.textContent = label;
        return link;
    }

    function renderRow(row) {
        var rowElement = document.createElement('tr');
        var id = String(row[tableConfig.id]);
        rowElement.dataset.rowId = id;

        var selectCell = document.createElement('td');
        selectCell.className = 'admin-select-column';
        var checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'form-check-input';
        checkbox.dataset.rowSelect = id;
        checkbox.setAttribute('aria-label', 'Select record ' + id);
        checkbox.checked = selected.has(id);
        selectCell.appendChild(checkbox);
        rowElement.appendChild(selectCell);

        tableConfig.fields.forEach(function (field) {
            addCell(rowElement, row, field, Boolean(tableConfig.editable[field]));
        });

        var actionCell = document.createElement('td');
        var actions = document.createElement('div');
        actions.className = 'admin-row-actions';
        actions.appendChild(makeActionLink('Edit', tableConfig.actionPage + '?id=' + encodeURIComponent(window.btoa(id)), 'btn-outline-primary'));
        var deleteButton = document.createElement('button');
        deleteButton.type = 'button';
        deleteButton.className = 'btn btn-sm btn-outline-danger';
        deleteButton.dataset.deleteRow = id;
        deleteButton.textContent = 'Delete';
        actions.appendChild(deleteButton);
        actionCell.appendChild(actions);
        rowElement.appendChild(actionCell);
        return rowElement;
    }

    function renderRows(rows, append) {
        if (!append) {
            body.replaceChildren();
            rowsById.clear();
        }
        if (!rows.length && !append) {
            var emptyRow = document.createElement('tr');
            var emptyCell = document.createElement('td');
            emptyCell.colSpan = tableConfig.columns;
            emptyCell.className = 'admin-table-message';
            emptyCell.textContent = searchInput.value || currentFilters().hasFilters
                ? 'No records match these search and filter options.'
                : 'No records found.';
            emptyRow.appendChild(emptyCell);
            body.appendChild(emptyRow);
            return;
        }
        var fragment = document.createDocumentFragment();
        rows.forEach(function (row) {
            var id = String(row[tableConfig.id]);
            if (rowsById.has(id)) return;
            rowsById.set(id, row);
            fragment.appendChild(renderRow(row));
        });
        body.appendChild(fragment);
    }

    function currentFilters() {
        var params = new URLSearchParams();
        var filterLabels = [];
        var query = searchInput.value.trim();
        if (query) {
            params.set('q', query);
            filterLabels.push(['Search', query]);
        }
        pageRoot.querySelectorAll('[data-filter]').forEach(function (control) {
            var value = control.value;
            if (!value) return;
            params.set(control.dataset.filter, value);
            var label = control.options
                ? control.options[control.selectedIndex].text
                : value;
            filterLabels.push([control.dataset.filter.replace('_', ' '), label]);
        });
        return { params: params, labels: filterLabels, hasFilters: filterLabels.length > 0 };
    }

    function renderFilterChips(filters) {
        activeFilters.replaceChildren();
        filters.labels.forEach(function (item) {
            var chip = document.createElement('span');
            chip.className = 'admin-filter-chip';
            chip.textContent = item[0] + ': ' + item[1];
            activeFilters.appendChild(chip);
        });
    }

    function updateSortIndicators() {
        pageRoot.querySelectorAll('[data-sort]').forEach(function (button) {
            var field = button.dataset.sort;
            button.classList.toggle('is-sorted', field === sort);
            button.closest('th').setAttribute('aria-sort', field === sort
                ? (direction === 'asc' ? 'ascending' : 'descending')
                : 'none');
            button.dataset.direction = field === sort ? direction : '';
        });
    }

    function updateBulkToolbar() {
        bulkToolbar.hidden = selected.size === 0;
        selectedCount.textContent = String(selected.size);
        var selectAll = pageRoot.querySelector('[data-select-all]');
        var visibleChecks = Array.from(body.querySelectorAll('[data-row-select]'));
        selectAll.checked = visibleChecks.length > 0 && visibleChecks.every(function (check) {
            return check.checked;
        });
        selectAll.indeterminate = visibleChecks.some(function (check) {
            return check.checked;
        }) && !selectAll.checked;
    }

    function updateResultState() {
        resultCount.textContent = total + (entity === 'book' ? ' bookings' : ' users');
        loader.hidden = !loading;
        sentinel.hidden = !hasMore;
        endMarker.hidden = hasMore || rowsById.size === 0;
        updateBulkToolbar();
    }

    function setError(message) {
        errorBox.textContent = message;
        errorBox.hidden = !message;
        retryButton.hidden = !message;
    }

    function cancelActiveEdit() {
        if (!activeEditor) return;
        var edit = activeEditor;
        restoreCell(edit.cell, rowsById.get(edit.id), edit.field);
    }

    function showNotice(message, isError) {
        window.clearTimeout(noticeTimer);
        notice.textContent = message;
        notice.classList.toggle('is-error', Boolean(isError));
        notice.classList.toggle('is-visible', Boolean(message));
        if (message) {
            noticeTimer = window.setTimeout(function () {
                notice.classList.remove('is-visible');
            }, 3500);
        }
    }

    async function loadRows(reset) {
        if (reset) cancelActiveEdit();
        if (loading) {
            if (!reset) return;
            if (controller) controller.abort();
        }
        loading = true;
        setError('');
        updateResultState();
        if (reset) {
            offset = 0;
            total = 0;
            hasMore = true;
            selected.clear();
            rowsById.clear();
            body.replaceChildren();
        }
        var filters = currentFilters();
        renderFilterChips(filters);
        filters.params.set('entity', entity);
        filters.params.set('sort', sort);
        filters.params.set('direction', direction);
        filters.params.set('limit', String(pageSize));
        filters.params.set('offset', String(offset));
        var requestController = new AbortController();
        controller = requestController;
        try {
            var response = await fetch('table_api.php?' + filters.params.toString(), {
                headers: { Accept: 'application/json' },
                signal: requestController.signal
            });
            var data = await response.json();
            if (controller !== requestController) return;
            if (!response.ok) throw new Error(data.error || 'Unable to load records.');
            total = data.total;
            renderRows(data.rows, !reset);
            offset += data.rows.length;
            hasMore = Boolean(data.has_more);
            updateResultState();
        } catch (error) {
            if (error.name === 'AbortError') return;
            if (controller !== requestController) return;
            setError(error.message || 'A network error prevented the table from loading.');
            hasMore = false;
            updateResultState();
        } finally {
            if (controller === requestController) {
                loading = false;
                updateResultState();
            }
        }
    }

    function beginEdit(cell) {
        if (activeEditor || !cell.dataset.field) return;
        var id = cell.closest('tr').dataset.rowId;
        var field = cell.dataset.field;
        var fieldType = tableConfig.editable[field];
        if (!fieldType) return;
        var row = rowsById.get(id);
        if (!row) return;
        var originalValue = String(row[field] ?? '');
        activeEditor = { cell: cell, id: id, field: field, saving: false };
        cell.classList.add('is-editing');
        cell.replaceChildren();

        var input;
        if (fieldType === 'status' || fieldType === 'role') {
            input = document.createElement('select');
            var options = fieldType === 'status'
                ? [['accept', 'Confirmed'], ['not_accept', 'Unconfirmed']]
                : [['normal', 'Normal'], ['admin', 'Admin']];
            options.forEach(function (option) {
                var item = document.createElement('option');
                item.value = option[0];
                item.textContent = option[1];
                input.appendChild(item);
            });
        } else if (fieldType === 'textarea') {
            input = document.createElement('textarea');
            input.rows = 3;
        } else {
            input = document.createElement('input');
            input.type = fieldType;
        }
        input.className = 'form-control form-control-sm';
        input.value = originalValue;
        input.maxLength = field === 'desk' ? 1000
            : field === 'phone_nu' ? 20
                : field === 'username' ? 5000
                    : 500;
        cell.appendChild(input);

        var actions = document.createElement('div');
        actions.className = 'admin-inline-actions';
        var save = document.createElement('button');
        save.type = 'button';
        save.className = 'btn btn-sm btn-primary';
        save.dataset.inlineSave = '';
        save.textContent = 'Save';
        var cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.className = 'btn btn-sm btn-outline-secondary';
        cancel.dataset.inlineCancel = '';
        cancel.textContent = 'Cancel';
        actions.append(save, cancel);
        cell.appendChild(actions);
        input.focus();
        if (input.select && input.type !== 'date' && input.type !== 'time') input.select();
    }

    function restoreCell(cell, row, field) {
        cell.classList.remove('is-editing');
        var rendered = renderRow(row);
        var fieldIndex = tableConfig.fields.indexOf(field) + 1;
        var freshCell = rendered.children[fieldIndex];
        cell.replaceWith(freshCell);
        activeEditor = null;
    }

    async function saveEdit() {
        if (!activeEditor) return;
        var edit = activeEditor;
        if (edit.saving) return;
        var input = edit.cell.querySelector('input, select, textarea');
        var value = input.value.trim();
        if (!value) {
            input.setCustomValidity('This field is required.');
            input.reportValidity();
            return;
        }
        if (input.type === 'email' && !input.checkValidity()) {
            input.reportValidity();
            return;
        }
        var saveButton = edit.cell.querySelector('[data-inline-save]');
        edit.saving = true;
        saveButton.disabled = true;
        try {
            var confirmed = window.adminConfirm
                ? await window.adminConfirm('Save changes?', 'Update this event or user record?', 'Save Changes')
                : true;
            if (!confirmed) {
                edit.saving = false;
                saveButton.disabled = false;
                return;
            }
            var response = await fetch('table_api.php?entity=' + encodeURIComponent(entity), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': pageRoot.dataset.csrf,
                    Accept: 'application/json'
                },
                body: JSON.stringify({ action: 'update', id: edit.id, field: edit.field, value: value })
            });
            var data = await response.json();
            if (!response.ok) throw new Error(data.error || 'Unable to save this value.');
            var row = rowsById.get(edit.id);
            if (row) row[edit.field] = data.value;
            if (activeEditor === edit && edit.cell.isConnected && row) {
                restoreCell(edit.cell, row, edit.field);
            } else if (activeEditor === edit) {
                activeEditor = null;
            }
            showNotice('Changes saved.', false);
        } catch (error) {
            if (activeEditor === edit && edit.cell.isConnected) {
                restoreCell(edit.cell, rowsById.get(edit.id), edit.field);
            } else if (activeEditor === edit) {
                activeEditor = null;
            }
            showNotice(error.message || 'A network error prevented saving.', true);
        }
    }

    async function runBulkAction(action, ids, value) {
        if (!ids.length) return;
        var title;
        var message;
        var confirmLabel;
        if (action === 'delete') {
            title = 'Delete selected records?';
            message = 'Delete ' + ids.length + ' selected record(s)? This cannot be undone.';
            confirmLabel = 'Confirm Delete';
        } else if (entity === 'book') {
            title = value === 'accept' ? 'Approve selected events?' : 'Mark selected events unconfirmed?';
            message = value === 'accept'
                ? 'Make ' + ids.length + ' selected event(s) publicly confirmed?'
                : 'Mark ' + ids.length + ' selected event(s) as unconfirmed?';
            confirmLabel = value === 'accept' ? 'Approve' : 'Set Unconfirmed';
        } else {
            title = 'Update selected account levels?';
            message = 'Apply this account level to ' + ids.length + ' selected user(s)?';
            confirmLabel = 'Update';
        }
        var confirmed = window.adminConfirm
            ? await window.adminConfirm(title, message, confirmLabel)
            : window.confirm(message);
        if (!confirmed) return;
        try {
            var response = await fetch('table_api.php?entity=' + encodeURIComponent(entity), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': pageRoot.dataset.csrf,
                    Accept: 'application/json'
                },
                body: JSON.stringify({
                    action: 'bulk',
                    bulk_action: action,
                    value: value,
                    ids: ids
                })
            });
            var data = await response.json();
            if (!response.ok) throw new Error(data.error || 'The selected records could not be updated.');
            selected.clear();
            showNotice(action === 'delete' ? 'Selected records deleted.' : 'Selected records updated.', false);
            await loadRows(true);
        } catch (error) {
            showNotice(error.message || 'A network error prevented the bulk action.', true);
        }
    }

    searchInput.addEventListener('input', function () {
        window.clearTimeout(searchTimer);
        searchTimer = window.setTimeout(function () { loadRows(true); }, 250);
    });

    pageRoot.querySelector('[data-clear-search]').addEventListener('click', function () {
        searchInput.value = '';
        loadRows(true);
        searchInput.focus();
    });

    pageRoot.querySelectorAll('[data-filter]').forEach(function (control) {
        control.addEventListener('change', function () { loadRows(true); });
    });

    pageRoot.querySelector('[data-clear-filters]').addEventListener('click', function () {
        pageRoot.querySelectorAll('[data-filter]').forEach(function (control) { control.value = ''; });
        searchInput.value = '';
        loadRows(true);
    });

    pageRoot.querySelectorAll('[data-sort]').forEach(function (button) {
        button.addEventListener('click', function () {
            var field = button.dataset.sort;
            if (sort === field) {
                direction = direction === 'asc' ? 'desc' : 'asc';
            } else {
                sort = field;
                direction = 'asc';
            }
            updateSortIndicators();
            loadRows(true);
        });
    });

    pageRoot.addEventListener('click', function (event) {
        var check = event.target.closest('[data-row-select]');
        if (check) {
            if (check.checked) selected.add(check.dataset.rowSelect);
            else selected.delete(check.dataset.rowSelect);
            updateBulkToolbar();
            return;
        }
        if (event.target.closest('[data-inline-save]')) {
            saveEdit();
            return;
        }
        if (event.target.closest('[data-inline-cancel]')) {
            var edit = activeEditor;
            if (edit) restoreCell(edit.cell, rowsById.get(edit.id), edit.field);
            return;
        }
        var deleteButton = event.target.closest('[data-delete-row]');
        if (deleteButton) {
            deleteButton.disabled = true;
            runBulkAction('delete', [deleteButton.dataset.deleteRow], '')
                .finally(function () { deleteButton.disabled = false; });
            return;
        }
        var editableCell = event.target.closest('.admin-editable-cell');
        if (editableCell && !event.target.closest('button, input, select, textarea')) {
            beginEdit(editableCell);
        }
    });

    pageRoot.addEventListener('keydown', function (event) {
        var cell = event.target.closest('.admin-editable-cell');
        if (cell && !activeEditor && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            beginEdit(cell);
        }
        if (activeEditor && event.key === 'Escape') {
            var edit = activeEditor;
            restoreCell(edit.cell, rowsById.get(edit.id), edit.field);
        }
        if (activeEditor && event.key === 'Enter' && event.target.tagName !== 'TEXTAREA') {
            event.preventDefault();
            saveEdit();
        }
    });

    pageRoot.querySelector('[data-select-all]').addEventListener('change', function (event) {
        body.querySelectorAll('[data-row-select]').forEach(function (checkbox) {
            checkbox.checked = event.target.checked;
            if (checkbox.checked) selected.add(checkbox.dataset.rowSelect);
            else selected.delete(checkbox.dataset.rowSelect);
        });
        updateBulkToolbar();
    });

    pageRoot.querySelector('[data-cancel-selection]').addEventListener('click', function () {
        selected.clear();
        body.querySelectorAll('[data-row-select]').forEach(function (checkbox) { checkbox.checked = false; });
        updateBulkToolbar();
    });

    retryButton.addEventListener('click', function () {
        if (rowsById.size === 0) loadRows(true);
        else {
            hasMore = true;
            loadRows(false);
        }
    });

    pageRoot.querySelectorAll('[data-bulk-action]').forEach(function (button) {
        button.addEventListener('click', async function () {
            var valueControl = pageRoot.querySelector('[data-bulk-value]');
            button.disabled = true;
            try {
                await runBulkAction(button.dataset.bulkAction, Array.from(selected), valueControl ? valueControl.value : '');
            } finally {
                button.disabled = false;
            }
        });
    });

    if ('IntersectionObserver' in window) {
        var observer = new IntersectionObserver(function (entries) {
            if (entries.some(function (entry) { return entry.isIntersecting; }) && hasMore && !loading) {
                loadRows(false);
            }
        }, { root: tableWrap, rootMargin: '160px' });
        observer.observe(sentinel);
    } else {
        tableWrap.addEventListener('scroll', function () {
            if (hasMore && !loading && tableWrap.scrollTop + tableWrap.clientHeight >= tableWrap.scrollHeight - 160) {
                loadRows(false);
            }
        });
    }

    updateSortIndicators();
    loadRows(true);
}());
