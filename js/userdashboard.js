// SIDEBAR TOGGLE
function toggleSidebar(){
    document.querySelector(".sidebar").classList.toggle("active");
    document.querySelector(".overlay").classList.toggle("active");
}
function closeSidebar(){
    document.querySelector(".sidebar").classList.remove("active");
    document.querySelector(".overlay").classList.remove("active");
}
// ESC KEY CLOSE
document.addEventListener('keydown', function(e){
    if(e.key === "Escape") closeSidebar();
});

// SORTABLE LINKS
new Sortable(document.getElementById('linksSortable'), {
    animation: 150,
    handle: '.drag-handle',
    onEnd: function () {
        let order = [];
        document.querySelectorAll('.drag-item').forEach((el, index) => {
            order.push({id: el.dataset.id, position: index + 1});
        });
        fetch('update_link_order.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(order)
        });
    }
});





function toggleLink(id, iconEl){

    fetch("toggle_link.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
    })
    .then(res => res.text())
    .then(status => {

        const active = status == 1;

        iconEl.className = "fa-solid " + (active ? "fa-eye" : "fa-eye-slash");
        iconEl.style.color = active ? "#22c55e" : "#ef4444";

        const pIcon = document.querySelector(
            `.preview-icon[data-id='${id}']`
        );

        const pBtn = document.querySelector(
            `.preview-link[data-id='${id}']`
        );

        if(pIcon) pIcon.style.display = active ? "flex" : "none";
        if(pBtn)  pBtn.style.display  = active ? "block" : "none";
    });
}
function openEditModal(id,title,url,icon){
    document.getElementById("edit_id").value = id;
    document.getElementById("edit_title").value = title;
    document.getElementById("edit_url").value = url;
    document.getElementById("edit_icon").value = icon;
    document.getElementById("editModal").style.display = "flex";
}

function closeEditModal(){
    document.getElementById("editModal").style.display = "none";
}

function saveEdit(){
    const id    = edit_id.value;
    const title = edit_title.value;
    const url   = edit_url.value;
    const icon  = edit_icon.value;

    fetch("update_link.php",{
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:`id=${id}&title=${title}&url=${url}&icon=${icon}`
    })
    .then(()=> location.reload());
}
function deleteLink(id){
    if(!confirm("Delete this link?")) return;

    fetch("delete_link.php",{
        method:"POST",
        headers:{ "Content-Type":"application/x-www-form-urlencoded" },
        body:"id="+id
    })
    .then(()=> location.reload());
}
function copyProfileLink(){
    const input = document.getElementById("publicProfileLink");
    navigator.clipboard.writeText(input.value);

    alert("Profile link copied!");
}
function toggleLeadForm(status){

    fetch("../admin/ajax/toggle_lead_form.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "status=" + status
    });

    const preview = document.getElementById("previewLeadForm");

    if(status == 1){
        // ON → reload so PHP condition works
        if(!preview){
            location.reload();
        }
    }else{
        // OFF → instantly remove from preview
        if(preview){
            preview.remove();
        }
    }
}
function togglePromotion(id, el){
    fetch("../admin/ajax/toggle_promotion.php",{
        method:"POST",
        headers:{"Content-Type":"application/x-www-form-urlencoded"},
        body:"id="+id
    })
    .then(res => res.text())
    .then(st => {
        // Update the eye icon in the dashboard
        el.className = "fa-solid " + (st==1 ? "fa-eye" : "fa-eye-slash");
        el.style.color = st==1 ? "#22c55e" : "#ef4444";

        // Find the promo card in the preview
        let promoCard = document.querySelector(`.promo-card[data-id='${id}']`);
        const previewContainer = document.querySelector(".preview .phone");

        if(st == 1){
            // If active
            if(promoCard){
                // Show it if already exists
                promoCard.style.display = "block";
            } else {
                // If it doesn't exist, create a new one
                let promoRow = el.closest(".promo-row");
                let imgSrc = promoRow.querySelector("img").src;
                let title  = promoRow.querySelector("strong").innerText;
                let type   = promoRow.querySelector("small").innerText;
                let actionLink = "#"; // Replace with real link if needed

                promoCard = document.createElement("a");
                promoCard.className = "promo-card";
                promoCard.dataset.id = id;
                promoCard.href = actionLink;
                promoCard.target = "_blank";

                promoCard.innerHTML = `
                    <img src="${imgSrc}">
                    <div class="promo-info">
                        <strong>${title}</strong>
                        <span>${type}</span>
                    </div>
                `;

                // Insert at the correct position based on dashboard order
                const allPromoIds = Array.from(document.querySelectorAll(".promo-row"))
                    .map(row => row.dataset.id);

                // Find the index of this promo
                const index = allPromoIds.indexOf(id);

                if(index >= previewContainer.children.length){
                    previewContainer.appendChild(promoCard);
                } else {
                    previewContainer.insertBefore(promoCard, previewContainer.children[index]);
                }
            }
        } else {
            // If inactive, hide instead of removing
            if(promoCard) promoCard.style.display = "none";
        }
    });
}

function deletePromotion(id){
    if(!confirm("Delete this promotion?")) return;

    fetch("../admin/ajax/delete_promotion.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "id=" + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(res => {
        if(res === "OK"){
            alert("Promotion deleted successfully");
            location.reload();
        } else {
            alert("Failed to delete promotion: " + res);
        }
    })
    .catch(err => alert("Error: " + err));
}

// Open Add Promotion Modal
function openAddPromotionModal(){
    document.getElementById("addPromoModal").style.display = "flex";
}

// Close Add Promotion Modal
function closeAddPromotionModal(){
    document.getElementById("addPromoModal").style.display = "none";
}

// Close modal if clicking outside content
window.addEventListener("click", function(e){
    const modal = document.getElementById("addPromoModal");
    if(e.target === modal){
        modal.style.display = "none";
    }
});


// Open Modal
function openEditPromoModalMain(id, title, description, actionLink, image){
    document.getElementById("editPromoIdMain").value = id;
    document.getElementById("editPromoTitleMain").value = title;
    document.getElementById("editPromoDescriptionMain").value = description;
    document.getElementById("editPromoActionLinkMain").value = actionLink;

    const img = document.getElementById("editPromoImgPreviewMain");
    img.src = image ? "../uploads/promotions/" + image : "";

    document.getElementById("editPromoModalMain").style.display = "flex";
}

function closeEditPromoModalMain(){
    document.getElementById("editPromoModalMain").style.display = "none";
}



// Close modal if clicking outside content


// Save Promo
function saveEditPromoMain(){
    const id = document.getElementById("editPromoIdMain").value;
    const title = document.getElementById("editPromoTitleMain").value;
    const description = document.getElementById("editPromoDescriptionMain").value;
    const actionLink = document.getElementById("editPromoActionLinkMain").value;
    const imageFile = document.getElementById("editPromoImageMain").files[0];

    const formData = new FormData();
    formData.append("id", id);
    formData.append("title", title);
    formData.append("description", description);
    formData.append("action_link", actionLink);
    if(imageFile) formData.append("image", imageFile);

    fetch("../admin/ajax/edit_promotion.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(res => {
        if(res === "OK"){
            alert("Promotion updated successfully");
            location.reload();
        } else {
            alert("Error: " + res);
        }
        closeEditPromoModalMain();
    })
    .catch(err => alert("Fetch error: " + err));
}
