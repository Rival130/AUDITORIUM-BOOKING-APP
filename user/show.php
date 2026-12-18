<?php
    require '../koneksaun.php';
?>

    <section class="content">
        <section class="about">

            <div class="avizu-grid">
                <?php
                    $qry = mysqli_query($konek, "SELECT title,date,start,end,desk FROM book where id_event order by date desc");
                    while ($data = mysqli_fetch_assoc($qry)) {
                ?>

                <div class="grid-item">
                    <div><?php echo $data['data_publika']; ?></div>
                    <h3><a href="news_detail.php?id=<?php echo base64_encode($data['id_avizu']); ?>"><?php echo $data['titulu_avizu']; ?></a></h3>
                    <div>
                        <ul><li class="news_author"><span>Publika husi: </span><h4 href="#"> <?php echo $data['user']; ?></h4></li></ul>
                    </div>
                    <div class="button">
                        <!-- <a href="news_detail.php?id=<?php echo base64_encode($data['id_avizu']); ?>" class="btn">Detallu</a> -->
                    </div>
                </div>

                <?php }
                ?>

            </div>
    
        </section>

        <!-- <aside>
            <h2 class="sidebar_title">Lista Avizu Sira</h2> -->
                    
            <!-- <div class="sidebar_search">
                <form action="#" id="sidebar_search_form" class="sidebar_search_form">
                    <input type="text" class="search_input" placeholder="Search" required="required">
                    <button class="search_button"><img src="images/search.png" alt=""></button>
                </form>
            </div> -->

            <!-- <div class="avizu-sira">
                <ul>

                    <?php
                        $qry = mysqli_query($konek, "SELECT * FROM tbla_avizu where id_avizu order by data_publika desc limit 100");
                        while ($data = mysqli_fetch_assoc($qry)) {
                    ?>

                    <li><a href="index.php?id=<?php echo base64_encode($data['id_avizu']); ?>"><?php echo $data['titulu_avizu']; ?></a></li>
                    
                    <?php }
                    ?>

                </ul> 
            </div>
        </aside> -->
    </section>