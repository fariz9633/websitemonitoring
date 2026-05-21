@extends('layouts.app')

@section('title', 'Dashboard — ' . config('app.name'))

@section('content')

    <h1>Website Monitor</h1>

    <div class="form-group">
        <label for="client-select">Select a client:</label>
        <select id="client-select">
            <option value="">-- Choose a client --</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}">{{ $client->email }}</option>
            @endforeach
        </select>
    </div>

   
    <ul id="website-list" class="website-list" style="display:none;"></ul>

    <p id="empty-state"        class="empty-state"        style="display:none;">
        No websites found for this client.
    </p>

    <p id="loading-indicator"  class="loading-indicator"  style="display:none;">
        Loading&hellip;
    </p>

@endsection

@section('dialog')
<div id="confirm-dialog"
     class="dialog-overlay"
     role="dialog"
     aria-modal="true"
     aria-labelledby="dialog-message">
    <div class="dialog-box">
        <p id="dialog-message"></p>
        <div class="dialog-actions">
            <button id="btn-continue" class="btn btn-primary">Continue</button>
            <button id="btn-cancel"   class="btn btn-secondary">Cancel</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {

    /* Element references */
    var $select      = $('#client-select');
    var $list        = $('#website-list');
    var $emptyState  = $('#empty-state');
    var $loading     = $('#loading-indicator');
    var $dialog      = $('#confirm-dialog');
    var $dialogMsg   = $('#dialog-message');
    var pendingUrl   = '';

    /*  Helpers  */

    function showLoading() {
        $loading.show();
        $list.hide();
        $emptyState.hide();
    }

    function hideLoading() {
        $loading.hide();
    }

    function renderWebsites(websites) {
        $list.empty();

        if (websites.length === 0) {
            $emptyState.show();
            return;
        }

        $.each(websites, function (i, site) {
            var $a = $('<a>')
                .attr('href', '#')
                .text(site.url)
                .on('click', function (e) {
                    e.preventDefault();
                    openDialog(site.url);
                });

            $list.append($('<li>').append($a));
        });

        $list.show();
    }

    function clearWebsites() {
        $list.empty().hide();
        $emptyState.hide();
    }

    /* Dialog  */

    function openDialog(url) {
        pendingUrl = url;
        $dialogMsg.text('You are about to visit ' + url + '. Do you want to continue?');
        $dialog.addClass('is-open');
    }

    function closeDialog() {
        $dialog.removeClass('is-open');
        pendingUrl = '';
    }

    $('#btn-continue').on('click', function () {
        if (pendingUrl) {
            window.open(pendingUrl, '_blank', 'noopener,noreferrer');
        }
        closeDialog();
    });

    $('#btn-cancel').on('click', closeDialog);

    $dialog.on('click', function (e) {
        if ($(e.target).is($dialog)) {
            closeDialog();
        }
    });

    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDialog();
        }
    });

    $select.on('change', function () {
        var clientId = $(this).val();

        clearWebsites();

        if (!clientId) return;

        showLoading();

        $.ajax({
            url: '/api/clients/' + clientId + '/websites',
            method: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            success: function (response) {
                renderWebsites(response.data);
            },
            error: function (xhr, status, error) {
                console.error('Failed to load websites:', status, error);
                $emptyState.text('Failed to load websites. Please try again.').show();
            },
            complete: function () {
                hideLoading();
            }
        });
    });

});
</script>
@endpush
