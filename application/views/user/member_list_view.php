<style>
    .description {
        white-space: normal;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        width: 100%;
        /* max-width: 400px; */
    }

    .imagePreview {
        max-width: 200px;
        max-height: 400px;
        margin: 0 auto;
    }

    .profile-img {
        max-width: 100px;
        max-height: 100px;
        margin: 0 0 4px 0;
        border-radius: 8px;
    }

    .highlight-self {
        background-color: #5a67d845 !important;
        transition: background-color 0.5s ease;
    }

    .highlight-child {
        background-color: #4FD1C545 !important;
        transition: background-color 0.5s ease;
    }

    .highlight-female {
        background-color: #fd9bff45;
        transition: background-color 0.5s ease;
    }

    .highlight-legend {
        font-size: 14px;
        margin-bottom: 10px;
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .legend-box {
        width: 18px;
        height: 18px;
        display: inline-block;
        border-radius: 4px;
    }

    /* Match your highlight colors */
    .legend-box.parent {
        background-color: #5a67d845;
    }

    .legend-box.child {
        background-color: #4FD1C545;
    }

    .legend-box.female {
        background-color: #fd9bff45;
    }
</style>

<link href="assets/vendors/choices/choices.min.css" rel="stylesheet">
<link href="assets/vendors/flatpickr/flatpickr.min.css" rel="stylesheet">

<div class="container-fluid px-0 mb-4">
    <div class="card">
        <div class="card-header">
            <div class="d-flex gap-3 flex-column flex-md-row align-items-center justify-content-between">
                <h4 class="mb-0">કુટુંબના સભ્યોની સૂચિ</h4>
                <a href="user/member/add?id=<?php echo $branch_id; ?>&item_id=0&token=<?php echo $branch_token ?>" class="btn btn-primary">કુટુંબના સભ્યને ઉમેરો</a>
            </div>
        </div>
        <div class="card-body py-0">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead style="white-space: nowrap;">
                        <tr class="table-dark">
                            <th class="fw-bold">ક્રિયા</th>
                            <th class="fw-bold">આઈડી</th>
                            <th class="fw-bold">નામ</th>
                            <th class="fw-bold">સંબંધ</th>
                            <th class="fw-bold">જન્મ તારીખ</th>
                            <th class="fw-bold">ઉંમર</th>
                            <th class="fw-bold">અભ્યાસ</th>
                            <th class="fw-bold">વૈવાહિક સ્થિતિ</th>
                            <th class="fw-bold">વ્યવસાય</th>
                            <th class="fw-bold">બ્લડ ગ્રુપ</th>
                            <th class="fw-bold">સરનામું</th>
                        </tr>
                    </thead>
                    <tbody style="white-space: nowrap;" id="item_list">
                        <tr>
                            <th colspan="99">
                                <div id="loading_message" class="text-center" style="display:none;">Loading...</div>
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="row p-3">
                <div id="pagination"></div>
            </div>
        </div>
        <div class="card-footer text-muted">
            <div class="highlight-legend">
                <span class="legend-box parent"></span> પિતા
                <span class="legend-box child"></span> પુત્ર
                <span class="legend-box female"></span> પુત્રી
            </div>

        </div>

    </div>

    <!-- Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteModalLabel">શું તમે <span id="delete_item_name"></span>ને કાઢી નાખશો?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>તમે આને પાછું ફેરવી શકશો નહીં!</p>
                    <input type="hidden" class="form-control" value="" id="delete_item_id" name="delete_item_id">
                </div>
                <div class="modal-footer gap-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">બંધ કરો</button>
                    <button type="button" class="btn btn-primary" onclick="delete_item()">હા, કાઢી નાખો!</button>
                </div>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    var base_url = "<?php echo base_url() ?>";
    var imageChange = 'no';
</script>

<script src="assets/vendors/choices/choices.min.js"></script>
<script src="assets/vendors/flatpickr/flatpickr.min.js"></script>

<script>
    function addHoverEffect() {
        document.querySelectorAll('tr[data-id]').forEach(row => {

            row.addEventListener('mouseenter', () => {
                const id = row.getAttribute('data-id');

                // Highlight itself
                row.classList.add('highlight-self');

                // Highlight children
                document.querySelectorAll(`tr[data-child-id="${id}"]`).forEach(childRow => {
                    childRow.classList.add('highlight-child');
                });
            });

            row.addEventListener('mouseleave', () => {
                const id = row.getAttribute('data-id');

                // Remove highlight from itself
                row.classList.remove('highlight-self');

                // Remove highlight from children
                document.querySelectorAll(`tr[data-child-id="${id}"]`).forEach(childRow => {
                    childRow.classList.remove('highlight-child');
                });
            });

        });
    }
</script>

<script type="text/javascript">
    function delete_model(item_id, item_name) {
        $('#deleteModal').modal('show');
        $('#delete_item_id').val(item_id);
        $('#delete_item_name').html(item_name);
    }

    function delete_item() {
        var delete_item_id = $('#delete_item_id').val();
        $.ajax({
            url: base_url + 'user/member/delete?id=' + delete_item_id,
            method: "GET",

        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                if (resp.statuscode == "TXN") {
                    $('#deleteModal').modal('hide');
                    toastify(resp.statuscode, resp.message, 2000);
                    setTimeout(function() {
                        location.reload();
                    }, 100);
                } else {
                    toastify(resp.statuscode, resp.message, 2000);
                }
            } catch (err) {
                console.error('internal server error', err);
                toastify('ERR', 'internal server error', 2000);
            }

        }).catch((error) => {
            console.error('Error:', error);
            toastify('ERR', error, 2000);
        });
    }

    // 

    var currentPage = 1;

    function fetch_items(currentPage, family_id = 0) {
        $('#loading_message').show();
        $.ajax({
            url: base_url + 'user/member/get',
            method: "POST",
            data: {
                page: currentPage,
                limit: 1,
                search_item: "",
                family_id: family_id,
            }
        }).then((response) => {
            try {
                let resp = JSON.parse(response);
                let totalItems = resp.total_items;
                $('#total_state').html(totalItems);
                if (resp.items_row.length != 0) {
                    render_item(resp.items_row);
                } else {
                    $('#item_list').html('<tr><th colspan="99"><div class="text-center">કોઈ કૌટુંબિક ડેટા મળ્યો નથી</div></th></tr>');
                }
                $('#pagination').html(resp.pagination);
            } catch (err) {
                console.error('internal server error', err);
            }

        }).catch((error) => {
            console.error('Error:', error);
        });
    }

    function render_item(data) {
        var item_list = $("#item_list");
        item_list.empty();

        $.each(data, function(index, item) {
            var branch_id = item.id;
            var branch_name = item.branch_name;
            var founder_image = item.founder_image;
            $.each(item.member_list, function(memberIndex, item) {
                var isFirstRow = memberIndex === 0;

                var isoDate = item.dob;
                var [year, month, day] = isoDate.split("-");
                var dob = `${day}/${month}/${year}`;

                function calculateAge(dob) {
                    if (!dob || dob === "0000-00-00") return '-';

                    const birthDate = new Date(dob);
                    const today = new Date();

                    let age = today.getFullYear() - birthDate.getFullYear();
                    const monthDiff = today.getMonth() - birthDate.getMonth();

                    // Adjust if birthday hasn't occurred this year
                    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                        age--;
                    }

                    return age + ' yrs';
                }

                let age = item.is_alive === 'yes' ? calculateAge(item.dob) : (item.dod ? 'Dead' : '-');
                var marital_status_arr = {
                    'single': 'સિંગલ',
                    'married': 'લગ્ન કર્યા',
                    'divorced': 'છૂટાછેડા લીધા',
                    'widowed': 'વિધવા'
                };
                let marital_status = marital_status_arr[item.marital_status];
                let highlight_female = item.relationship == "પુત્રી" ? "highlight-female" : "";

                var row = `<tr data-id="${item.id}" data-child-id="${item.father_id}" class="${highlight_female}">
                    <td>
                        <a class="text-primary" type="button" href="user/member/add?id=<?php echo $branch_id; ?>&item_id=${item.id}&token=<?php echo $branch_token ?>"><span class="fas fa-edit" data-feather=""></span></i></a> | 
                        <a class="text-primary" type="button" onclick="delete_model(${item.id},'${item.name} ${item.last_name}')"><span class="fas fa-trash" data-feather="trash-2"></span></a>
                    </td>
                    ${isFirstRow ? `
                    <td>
                        <div>કુટુંબ<br /><strong>${branch_id}</strong></div>
                        <div class="profile-name">${branch_name}</div>
                    </td>
                    ` : '<td></td>'}
                    <td>${item.profile_image != "" ? 
                            `<img src="${item.profile_image}" class="profile-img" onclick="image_view(this.src)">` : 
                            ``
                        }
                        <br/>
                        ${item.name} ${item.father_name ?? ""} ${item.last_name}</td>
                    <td>${item.relationship || '-'}</td>
                    <td>${dob}</td>
                    <td>${age}</td>
                    <td>${item.study || '-'}</td>
                    <td>${marital_status}<br />${item.spouse != "" ? "👫🏻 "+item.spouse : ""}</td>
                    <td>${item.profession || '-'}</td>
                    <td>${item.blood_group || '-'}</td>
                    <td>
                        ${item.address || '-'}
                        ${(item.mobile_no || item.email) ? `
                            <div class="contact-info">
                                ${item.mobile_no ? `<div><i class="fas fa-phone"></i>${item.mobile_no}</div>` : ''}
                                ${item.email && item.email !== '-' ? `<div><i class="fas fa-envelope"></i>${item.email}</div>` : ''}
                            </div>
                        ` : ''}
                    </td>
                </tr>`;

                item_list.append(row);
            });

            addHoverEffect();
        });
    }

    fetch_items(1, <?php echo $branch_id; ?>);
</script>