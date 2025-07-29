$(function () {
    const cookieName = 'lastActiveTab';

    // Helper functions for cookie
    const getCookie = name => document.cookie.split('; ').find(row => row.startsWith(name + '='))?.split('=')[1];
    const setCookie = (name, value, hours) => {
        const expires = new Date(Date.now() + hours * 3600000).toUTCString();
        document.cookie = `${name}=${value}; expires=${expires}; path=/`;
    };

    // Save clicked tab to cookie
    $('.dataTableTabs .nav-link').on('click', function () {
        setCookie(cookieName, $(this).data('bs-target'), 1);
    });

    const lastTab = getCookie(cookieName);
    const $tabs = $('.dataTableTabs .nav-link');
    const $panes = $('.dataTableTabs .tab-pane');

    $tabs.removeClass('active');
    $panes.removeClass('show active');

    if (lastTab && $(lastTab).length) {
        $(`[data-bs-target="${lastTab}"]`).addClass('active');
        $(lastTab).addClass('show active');
    } else {
        $tabs.first().addClass('active');
        $panes.first().addClass('show active');
    }

    window.setCookie = setCookie;
    window.getCookie = getCookie;
});
