function a(){$.get("/notifications/latest",function(i){s(i)})}function s(i){const t=$(".notification-dropdown");t.empty(),i.notifications.length>0?(t.append(`<div class="notifi__title" ><p>Last ${i.notifications.length} Unread Notifications</p></div>`),i.notifications.forEach(function(n){var o=new Date(`${n.timestamp}`);const e=`
                    <div onclick="window.location='/notifications/${n.id}'" class="notifi__item" >
                        <div class="bg-c1  type-${n.type} img-cir img-40 rounded-circle" >
                            <i class="fa-solid fa-${n.type}"></i>
                        </div>
                        <div class="content" >
                            <p>${n.title}</p>
                            <span class="date">${o.toDateString()}</span>
                        </div>
                    </div>
                `;t.append(e)}),t.append(`<div class="notifi__footer text-center" ><a href="'/notifications'">All notifications</a></div>`)):t.append('<div class="notifi__item text-center" ><div class="content" ><p>No unread notifications.</p></div></div>'),$(".notification-count").addClass("badge badge-danger").text(`${i.unreadCount}`)}$(document).ready(function(){$("body").hasClass("user-loggedIn")&&a()});
