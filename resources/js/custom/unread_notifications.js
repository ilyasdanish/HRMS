    // Fetch last 3 unread notifications of a specific type with total count using AJAX
    function fetchUnreadNotifications() {
        $.get('/notifications/latest', function (data) {
            displayNotifications(data);
        });
    }

    // Display notifications and total count in the UI
    function displayNotifications(data) {
        const container = $(".notification-dropdown");
        container.empty();

        if (data.notifications.length > 0) {
            container.append(`<div class="notifi__title" ><p>Last ${data.notifications.length} Unread Notifications</p></div>`);

            data.notifications.forEach(function (notification) {
                var now = new Date(`${notification.timestamp}`);
                const notificationHtml = `
                    <div onclick="window.location='/notifications/${notification.id}'" class="notifi__item" >
                        <div class="bg-c1  type-${notification.type} img-cir img-40 rounded-circle" >
                            <i class="fa-solid fa-${notification.type}"></i>
                        </div>
                        <div class="content" >
                            <p>${notification.title}</p>
                            <span class="date">${now.toDateString()}</span>
                        </div>
                    </div>
                `;
                container.append(notificationHtml);
            });
            container.append(`<div class="notifi__footer text-center" ><a href="'/notifications'">All notifications</a></div>`);
        } else {
            container.append(`<div class="notifi__item text-center" ><div class="content" ><p>No unread notifications.</p></div></div>`);
        }
        //containerCount.text(`${data.unreadCount}`);
        $('.notification-count').addClass('badge badge-danger').text(`${data.unreadCount}`);
    }

// Fetch last 3 unread notifications of a specific type with total count on page load
$(document).ready(function () {
    // Specify the notification type you want to fetch

    if($('body').hasClass('user-loggedIn')) {
        fetchUnreadNotifications();
    }
});

