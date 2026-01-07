function toggleLink(id){
    fetch("ajax/toggle_link.php",{
        method:"POST",
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:"id="+id
    }).then(()=>{
        location.reload();
    });
}

function deleteLink(id){
    if(!confirm("Delete this link?")) return;

    fetch("ajax/delete_link.php",{
        method:"POST",
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:"id="+id
    }).then(()=>{
        location.reload();
    });
}
