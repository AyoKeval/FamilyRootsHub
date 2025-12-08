<style>
    .tree {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
    }

    .member-group {
        display: flex;
        justify-content: flex-start;
        flex-direction: column;
    }

    .member {
        border-radius: 10px;
        padding: 10px;
        margin: 10px;
        background: white;
        display: inline-block;
        min-width: 100px;
        text-align: center;
    }

    .member.male {
        border: 3px solid #3874ff;
    }

    .member.female {
        border: 3px solid #fa3b1d;
    }

    .children {
        display: flex;
        justify-content: center;
        position: relative;
        gap: 20px;
    }

    .line {
        width: 4px;
        background: #cbd0dd8a;
        height: 20px;
        margin: auto;
    }

    .couple {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        /* gap: 10px; */
    }

    .couple-line {
        width: 20px;
        height: 4px;

        background: #cbd0dd8a;
        display: flex;
        justify-content: center;
    }
</style>

<div class="mb-9">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-0"><?= $pageTitle ?></h2>
        <div class="d-flex gap-2">
            <a href="<?php echo base_url('member/export_excel'); ?>" class="btn btn-primary">
                <i class="bi bi-file-earmark-excel"></i> Export to Excel
            </a>
        </div>
    </div>
    <!-- <div><?php echo json_encode($nodes); ?></div> -->
    <div class="row">
        <div class="col-12">
            <div id="tree" class="tree text-nowrap"></div>
        </div>
    </div>
</div>


<script>
    const members = <?php echo json_encode($nodes); ?>;
</script>

<script>
    const members2 = [{
            "member_id": "1",
            "father_id": null,
            "mother_id": null,
            "name": "Hada",
            "gender": "male"
        },
        {
            "member_id": "2",
            "father_id": "1",
            "mother_id": null,
            "name": "Pachan",
            "gender": "male"
        },
        {
            "member_id": "3",
            "father_id": "2",
            "mother_id": null,
            "name": "Lakha",
            "gender": "male"
        },
        {
            "member_id": "4",
            "father_id": "3",
            "mother_id": null,
            "name": "Kama",
            "gender": "male"
        },
        {
            "member_id": "5",
            "father_id": "4",
            "mother_id": null,
            "name": "Sundar",
            "gender": "male"
        },
        {
            "member_id": "6",
            "father_id": "5",
            "mother_id": null,
            "name": "Chhagan",
            "gender": "male"
        },
        {
            "member_id": "7",
            "father_id": "6",
            "mother_id": null,
            "name": "Jema",
            "gender": "male"
        },
        {
            "member_id": "8",
            "father_id": "7",
            "mother_id": null,
            "name": "Girdhar",
            "gender": "male"
        },
        {
            "member_id": "15",
            "father_id": "7",
            "mother_id": null,
            "name": "Girdhar",
            "gender": "male"
        },
        {
            "member_id": "16",
            "father_id": "7",
            "mother_id": null,
            "name": "Girdhar",
            "gender": "male"
        },
        {
            "member_id": "9",
            "father_id": null,
            "mother_id": null,
            "name": "Champa",
            "gender": "female"
        },
        {
            "member_id": "10",
            "father_id": "8",
            "mother_id": "9",
            "name": "Yogesh",
            "gender": "male"
        },
        {
            "member_id": "12",
            "father_id": null,
            "mother_id": null,
            "name": "Amrat",
            "gender": "female"
        },
        {
            "member_id": "13",
            "father_id": "10",
            "mother_id": "12",
            "name": "Keval",
            "gender": "male"
        },
        {
            "member_id": "14",
            "father_id": "10",
            "mother_id": "12",
            "name": "Mital",
            "gender": "female"
        }
    ];
    // Convert array to map for easy lookup
    const memberMap = {};
    members.forEach(m => memberMap[m.member_id] = m);

    // Build tree structure (recursively)
    function getChildren(parentId) {
        return members.filter(m => m.father_id === parentId || m.mother_id === parentId);
    }

    function buildTree(memberId) {
        const member = memberMap[memberId];
        if (!member) return "";

        // find spouse (someone whose father_id or mother_id matches this member)
        const spouse = members.find(m =>
            (m.gender !== member.gender) &&
            members.some(child =>
                (child.father_id === member.member_id && child.mother_id === m.member_id) ||
                (child.mother_id === member.member_id && child.father_id === m.member_id)
            )
        );

        const children = members.filter(
            m => m.father_id === member.member_id || m.mother_id === member.member_id
        );

        let html = `<div class="member-group">

            <div class="couple">

                <div class="card" style="max-width:20rem;">
                    <img class="card-img-top" src="" alt="..." />
                    <div class="card-body p-3">
                        <h5 class="card-title mb-0">${member.name}</h5>
                        <p class="card-text mb-0">sdas</p>
                        <p class="card-text"><span class="badge bg-primary">${member.gender}</span></p>
                    </div>
                </div>
                ${spouse ? `
                <div class="couple-line">
                    <div class="vertical"></div>
                </div>
                <div class="card female-card" style="max-width:20rem;">
                    <img class="card-img-top" src="" alt="..." />
                    <div class="card-body p-3">
                        <h5 class="card-title mb-0">${spouse.name}</h5>
                        <p class="card-text mb-0">sdas</p>
                        <p class="card-text"><span class="badge bg-danger">${spouse.gender}</span></p>
                    </div>
                </div>
                ` : ""}
            </div>
        `;

        if (children.length) {
            html += `<div class="line"></div><div class="children">`;
            children.forEach(child => {
                html += buildTree(child.member_id);
            });
            html += `</div>`;
        }

        html += `</div>`;
        return html;
    }

    // Find root (no father/mother)
    const root = members.find(m => !m.father_id && !m.mother_id);
    document.getElementById("tree").innerHTML = buildTree(root.member_id);
</script>