window.addEventListener('popstate', function(event) {
    setTimeout(function(){
        $('table').DataTable().destroy();
    },2000);
});