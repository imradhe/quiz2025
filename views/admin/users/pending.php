<?php
// Main content
?>
<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3">
        <h1 class="h2">Account Under Review</h1>
    </div>

    <div class="mx-5">
    <div class="alert alert-warning fs-5 text-center">
        <i class="bi bi-exclamation-triangle-fill text-warning"></i>
        Please wait for a while for your account to be approved. 
    </div>
    </div>
    <script>
        window.onload = function() {
var anchors = document.querySelectorAll("a");
anchors.forEach(anchor => {
    anchor.removeAttribute('href')
});
}
    </script>
</main>
</div>
</body>

</html>