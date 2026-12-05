<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>商品一覧</title>
    <style>
        body { font-family: san-serif; margin: 30px; background-color: #f9f9f9; }
        .search-box { margin-bottom: 20px; display:flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .search-box input, .search-box select { padding: 6px 10px; font-size: 14px; }
        .num-input { width: 90px; }
        .btn-search { background-color: #e69138; color: white; padding: 8px 16px; border-radius:4px; text-decoration: none; font-size: 14px; }
        .btn-create { padding: 6px 14px; cursor: pointer;}
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        th.sortable { cursor: pointer; user-select: none; }
        th.sortable:hover { background-color: #e2e2e2; }
        .btn-detail { background-color: #11a684; color: white; padding: 5px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; }
        .btn-delete { background-color: #d9534f; color: white; border: none; padding: 5px 12px; border-radius: 4px; cursor: pointer; font-size: 13px; }
    </style>
</head>
<script src="https://code.jquery.com/jquery-3.8.0.min.js"></script>
<body>
    <h1>商品一覧画面</h1>

    <div class="search-box">
        <form id="search-form" style="display: flex; flex-wrap: wrap; gap: 8px; align-items: center;">
            <input type="text" name="keyword" id="keyword" placeholder="検索キーワード">
            <select name="company_id" id="company_id">
                <option value="">メーカー名</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                @endforeach
            </select>
            <input type="number" name="min_price" id="min_price" class="num-input" placeholder="価格 下限">
            <span>～</span>
            <input type="number" name="max_price" id="max_price" class="num-input" placeholder="価格 上限">
            <input type="number" name="min_stock" id="min_stock" class="num-input" placeholder="在庫 下限">
            <span>～</span>
            <input type="number" name="max_stock" id="max_stock" class="num-input" placeholder="在庫 上限">
            <button type="submit" class="btn-search">検索</button>
        </form>
        <a href="{{ route('products.create') }}" class="btn-create">新規登録</a>
    </div>

<table>
    <thead>
        <tr>
            <th class="sortable" data-sort="id">ID</th>
            <th>商品画像</th>
            <th class="sortable" data-sort="product_name">商品名</th>
            <th class="sortable" data-sort="price">価格</th>
            <th class="sortable" data-sort="stock">在庫数</th>
            <th class="sortable" data-sort="company_id">メーカー名</th>
            <th>操作</th>
        </tr>
    </thead>
<tbody id="product-tbody">
    @foreach ($products as $product)
        <tr>
            <td>{{ $product->id }}</td>
            <td>
                @if ($product->img_path)
                <img src="{{ asset('storage/' . $product->img_path) }}" alt="商品画像" style="max-width: 80px;">
                @else
                    画像なし
                @endif
            </td>
            <td>{{ $product->product_name }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->stock }}</td>
            <td>{{ $product->company->company_name ?? '' }}</td>
            <td>
                <a href="{{ route('products.show', $product->id) }}" class="btn-detail">詳細</a>
                <button type="button"class="btn-delete" data-id="{{ $product->id }}">削除</button>
            </td>
        </tr>
    @endforeach
</tbody>
</table>

<script>
    $(function () {
        let currentSort = 'id';
        let currentDirection = 'desc';
        const storageBase = "{{ asset('storage') }}";
        const productBaseUrl = "{{ url('/products') }}";

        function fetchProducts() {
            $.ajax({
                url: "{{ route('products.index') }}",
                type: 'GET',
                dataType: 'json',
                data: {
                    keyword: $('#keyword').val(),
                    company_id: $('#company_id').val(),
                    min_price: $('#min_price').val(),
                    max_price: $('#max_price').val(),
                    min_stock: $('#min_stock').val(),
                    max_stock: $('#max_stock').val(),
                    sort: currentSort,
                    direction: currentDirection
                }
            }).done(function (response) {
                const tbody = $('#product-tbody');
                tbody.empty();
                
                response.products.forEach(function (product) {
                    const imgHtml = product.img_path
                        ? `<img src="${storageBase}/${product.img_path}" alt="商品画像" style="max-width: 80px;">`
                        : '画像なし';
                    const companyName = product.company ? product.company.company_name : '';

                    const row = `
                        <tr>
                            <td>${product.id}</td>
                            <td>${imgHtml}</td>
                            <td>${product.product_name}</td>
                            <td>${product.price}</td>
                            <td>${product.stock}</td>
                            <td>${companyName}</td>
                            <td>
                                <a href="${productBaseUrl}/${product.id}" class="btn-detail">詳細</a>
                                <button type="button" class="btn-delete" data-id="${product.id}">削除</button>
                            </td>
                        </tr>
                    `;
                    tbody.append(row);
                });
            }).fail(function () {
                alert('検索に失敗しました');
            });
        }

        // 1・2: 非同期検索
        $('#search-form').on('submit', function (e) {
            e.preventDefault();
        fetchProducts();
    });

    // 3: ヘッダークリックでソート
    $('.sortable').on('click', function (){
        const sortKey = $(this).data('sort');
        if (currentSort === sortKey) {
            currentDirection = (currentDirection === 'asc') ? 'desc' : 'asc';
        } else {
            currentSort = sortKey;
            currentDirection = 'asc';
        }
        fetchProducts();
    });

    // 4: 非同期削除 
    $(document).on('click', '.btn-delete', function () {
        if (!confirm('削除しますか?')) {
            return;
    }
    const btn = $(this);
    const id = btn.data('id');

    $.ajax({
        url: `${productBaseUrl}/${id}`,
        type: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    }).done(function () {
        btn.closest('tr').remove();
    }).fail(function () {
        alert('削除に失敗しました');
    });
});
    });
</script>
</body>
</html>