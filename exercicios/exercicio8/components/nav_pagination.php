<nav aria-label="Page navigation">
    <ul class="pagination">
        <?php if ($page > 1) { ?>
            <li class="page-item"><a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a></li>
        <?php } else { ?>
            <li class="page-item disabled"><a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a></li>
        <?php } ?>

        <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
            <?php
            if ($page == $i) {
                echo "<li class=\"page-item active\"><a class=\"page-link\" href=\"?page={$i}\">$i</a></li>";
            } else {
                echo "<li class=\"page-item\"><a class=\"page-link\" href=\"?page={$i}\">$i</a></li>";
            }
            ?>
        <?php } ?>

        <?php if ($page < $total_pages) { ?>
            <li class="page-item"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a></li>
        <?php } else { ?>
            <li class="page-item disabled"><a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a></li>
        <?php } ?>
    </ul>
</nav>