<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container">
    <h1>Handsets</h1>
    <div class="row">
        <div class="col-md-2">
            <div class="form-group">
                <select class="form-select" aria-label="Default select example" id="brandSelect">
                    <option selected value="">Select Brand</option>
                    <option value="Apple">Apple</option>
                    <option value="Samsung">Samsung</option>
                    <option value="Google">Google</option>
                    <option value="Huawei">Huawei</option>
                    <option value="Nokia">Nokia</option>
                    <option value="Motorola">Motorola</option>
                    <option value="LG">LG</option>
                    <option value="Sony">Sony</option>
                    <option value="HTC">HTC</option>
                  </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <div class="mb-3">
                    <label for="minPrice" class="form-label">Min Price</label>
                    <input type="number" class="form-control" id="minPrice" name="min-price" min="0">
                  </div>
                  <div class="mb-3">
                    <label for="maxPrice" class="form-label">Max Price</label>
                    <input type="number" class="form-control" id="maxPrice" name="max-price" min="0" max="9999">
                  </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <select class="form-select"  multiple aria-label="Default select example" id="featuresSelect">
                    <option selected value="">Select Features</option>
                    <option value="5G">5G</option>
                    <option value="4G">4G</option>
                    <option value="3G">3G</option>
                    <option value="2G">2G</option>
                    <option value="1G">1G</option>
                  </select>
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <input type="text" class="form-control" id="nameInput" name="name" placeholder="Search by name">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <button id="applyFilter">Apply Filter</button>
            </div>
        </div>
    </div>
</div>

<table id="dataTable" class="table table-bordered">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Brand</th>
      <th>Price</th>
      <th>Release Date</th>
      <th>Features</th>
    </tr>
  </thead>
  <tbody>
    <!-- Data will be inserted here -->
  </tbody>
</table>

<!-- Pagination Controls -->
<div class="d-flex justify-content-between align-items-center mt-3">
    <div class="pagination-info">
        <span id="paginationInfo">Showing 0 to 0 of 0 results</span>
    </div>
    <nav aria-label="Handsets pagination">
        <ul class="pagination" id="paginationControls">
            <!-- Pagination controls will be inserted here -->
        </ul>
    </nav>
    <div class="per-page-selector">
        <label for="perPageSelect" class="form-label me-2">Per page:</label>
        <select class="form-select form-select-sm" id="perPageSelect" style="width: auto;">
            <option value="10">10</option>
            <option value="25">25</option>
            <option value="50">50</option>
            <option value="100">100</option>
        </select>
    </div>
</div>

<script>
$(document).ready(function() {
    let currentPage = 1;
    let currentFilters = {};

    function fetchData(page = 1, name = '', brand = '', minPrice = '', maxPrice = '', features = '', perPage = 10) {
      // Store current filters
      currentFilters = { name, brand, minPrice, maxPrice, features, perPage };
      currentPage = page;

      // Construct the API URL with the filter parameters
      const apiUrl = `{{ url('/api/v1/handsets') }}?page=${page}&name=${name}&brand=${brand}&price_min=${minPrice}&price_max=${maxPrice}&features=${features}&per_page=${perPage}`;

      $.getJSON(apiUrl, function(data) {
        const tableBody = $('#dataTable tbody');
        tableBody.empty(); // Clear existing data

        // Loop through the received data and append rows to the table
        $.each(data.data, function(index, item) {
            console.log(item);
          tableBody.append(`
            <tr>
              <td>${item.id}</td>
              <td>${item.name}</td>
              <td>${item.brand}</td>
              <td>${item.price}</td>
              <td>${item.release_date}</td>
              <td>${item.features.join(', ')}</td>
            </tr>
          `);
        });

        // Update pagination controls
        updatePagination(data);
        updatePaginationInfo(data);
      }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error("Error fetching data:", textStatus, errorThrown);
        // Handle error, e.g., display an error message to the user
      });
    }

    function updatePagination(data) {
        const paginationControls = $('#paginationControls');
        paginationControls.empty();

        if (data.last_page <= 1) {
            return; // Don't show pagination if there's only one page
        }

        // Previous button
        const prevDisabled = data.current_page === 1 ? 'disabled' : '';
        paginationControls.append(`
            <li class="page-item ${prevDisabled}">
                <a class="page-link" href="#" data-page="${data.current_page - 1}">Previous</a>
            </li>
        `);

        // Page numbers
        for (let i = 1; i <= data.last_page; i++) {
            if (i === 1 || i === data.last_page || (i >= data.current_page - 2 && i <= data.current_page + 2)) {
                const active = i === data.current_page ? 'active' : '';
                paginationControls.append(`
                    <li class="page-item ${active}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `);
            } else if (i === data.current_page - 3 || i === data.current_page + 3) {
                paginationControls.append(`
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                `);
            }
        }

        // Next button
        const nextDisabled = data.current_page === data.last_page ? 'disabled' : '';
        paginationControls.append(`
            <li class="page-item ${nextDisabled}">
                <a class="page-link" href="#" data-page="${data.current_page + 1}">Next</a>
            </li>
        `);
    }

    function updatePaginationInfo(data) {
        const from = ((data.current_page - 1) * data.per_page) + 1;
        const to = Math.min(data.current_page * data.per_page, data.total);
        $('#paginationInfo').text(`Showing ${from} to ${to} of ${data.total} results`);
    }

    // Initial data load
    fetchData();

    // Event listener for the filter button
    $('#applyFilter').on('click', function() {
      const nameValue = $('#nameInput').val();
      const brandValue = $('#brandSelect').val();
      const minPriceValue = $('#minPrice').val();
      const maxPriceValue = $('#maxPrice').val();
      const featuresValue = $('#featuresSelect').val();
      const perPageValue = $('#perPageSelect').val();
      fetchData(1, nameValue, brandValue, minPriceValue, maxPriceValue, featuresValue, perPageValue);
    });

    // Event listener for pagination clicks
    $(document).on('click', '.pagination .page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page && !$(this).parent().hasClass('disabled')) {
            fetchData(page, currentFilters.name, currentFilters.brand, currentFilters.minPrice, currentFilters.maxPrice, currentFilters.features, currentFilters.perPage);
        }
    });

    // Event listener for per page selector
    $('#perPageSelect').on('change', function() {
        const perPageValue = $(this).val();
        fetchData(1, currentFilters.name, currentFilters.brand, currentFilters.minPrice, currentFilters.maxPrice, currentFilters.features, perPageValue);
    });

    // Optional: Trigger filter on 'keyup' for dynamic filtering
    // $('#nameInput').on('keyup', function() {
    //   const nameValue = $(this).val();
    //   const brandValue = $('#brandSelect').val();
    //   const minPriceValue = $('#minPrice').val();
    //   const maxPriceValue = $('#maxPrice').val();
    //   fetchData(nameValue, brandValue, minPriceValue, maxPriceValue);
    // });

  });
</script>