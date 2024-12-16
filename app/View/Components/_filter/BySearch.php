<form action="<?= $searchAction ?>" method="GET" class="filter-data-by-search">
    <input type="search" name="keyword" placeholder="Search By <?= $searchPlaceholder ?>" value="<?= $_GET['keyword'] ?? '' ?>">
    <button type="submit" class="button bg-primary">Search</button>
</form>