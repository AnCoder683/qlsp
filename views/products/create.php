<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>


<!-- BEGIN: MainContainer -->
<div class="container mx-auto px-4 py-8 max-w-5xl" data-purpose="page-wrapper">
<!-- BEGIN: HeaderSection -->
<header class="mb-8" data-purpose="page-header">
<div class="flex items-center justify-between">
<div>
<h1 class="text-2xl font-bold text-gray-900">Thêm Sản Phẩm Mới</h1>
<p class="text-sm text-gray-500 mt-1">Vui lòng điền đầy đủ thông tin để khởi tạo sản phẩm trong hệ thống.</p>
</div>
<a class="text-blue-600 hover:text-blue-700 text-sm font-medium flex items-center gap-1" href="#">
<svg class="h-4 w-4" fill="none" stroke="currentColor" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"></path>
</svg>
          Quay lại danh sách
        </a>
</div>
</header>
<!-- END: HeaderSection -->
<!-- BEGIN: FormCard -->
<main class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" data-purpose="main-form-container">
<form action="#" id="addProductForm" method="POST">
<!-- BEGIN: SectionBasicInfo -->
<section class="p-6 border-b border-gray-100">
<h2 class="text-lg font-semibold mb-6 text-gray-800 flex items-center gap-2">
<span class="w-2 h-6 bg-blue-600 rounded-full"></span>
            Thông tin cơ bản
          </h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Tên sản phẩm -->
<div class="col-span-1 md:col-span-2">
<label class="block text-sm font-medium text-gray-700 mb-1" for="product_name">Tên sản phẩm <span class="text-red-500">*</span></label>
<input class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="product_name" name="product_name" placeholder="Nhập tên sản phẩm..." required="" type="text"/>
</div>
<!-- Loại sản phẩm -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="category">Loại sản phẩm</label>
<select class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="category" name="category">
<option value="">Chọn loại sản phẩm</option>
<option value="electronics">Điện tử</option>
<option value="fashion">Thời trang</option>
<option value="food">Thực phẩm</option>
<option value="home">Gia dụng</option>
</select>
</div>
<!-- Đơn vị tính -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="unit">Đơn vị tính</label>
<input class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="unit" name="unit" placeholder="Ví dụ: Cái, Hộp, Kg..." type="text"/>
</div>
<!-- Mô tả -->
<div class="col-span-1 md:col-span-2">
<label class="block text-sm font-medium text-gray-700 mb-1" for="description">Mô tả chi tiết</label>
<textarea class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="description" name="description" placeholder="Mô tả đặc điểm sản phẩm..." rows="4"></textarea>
</div>
</div>
</section>
<!-- END: SectionBasicInfo -->
<!-- BEGIN: SectionInventoryAndPrice -->
<section class="p-6 border-b border-gray-100 bg-gray-50/50">
<h2 class="text-lg font-semibold mb-6 text-gray-800 flex items-center gap-2">
<span class="w-2 h-6 bg-blue-600 rounded-full"></span>
            Kho hàng &amp; Giá cả
          </h2>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
<!-- Số lượng tồn ban đầu -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="stock_initial">Tồn ban đầu</label>
<input class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="stock_initial" min="0" name="stock_initial" type="number" value="0"/>
</div>
<!-- Số lượng tồn hiện tại -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="stock_current">Tồn hiện tại</label>
<input class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="stock_current" min="0" name="stock_current" type="number" value="0"/>
</div>
<!-- Vị trí lưu kho -->
<div class="lg:col-span-2">
<label class="block text-sm font-medium text-gray-700 mb-1" for="location">Vị trí lưu kho</label>
<input class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="location" name="location" placeholder="Khu A - Kệ 01 - Tầng 2" type="text"/>
</div>
<!-- Giá vốn -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="cost_price">Giá vốn</label>
<div class="relative">
<input class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5 pr-12" id="cost_price" name="cost_price" placeholder="0" type="number"/>
<div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
<span class="text-sm">VNĐ</span>
</div>
</div>
</div>
<!-- Tỉ lệ lợi nhuận -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="profit_margin">Tỉ lệ lợi nhuận</label>
<div class="relative">
<input class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5 pr-8" id="profit_margin" name="profit_margin" placeholder="0" type="number"/>
<div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-400">
<span class="text-sm">%</span>
</div>
</div>
</div>
<!-- Giá bán (Calculated appearance) -->
<div class="lg:col-span-2">
<label class="block text-sm font-medium text-gray-700 mb-1" for="selling_price">Giá bán dự kiến</label>
<div class="relative">
<input class="w-full rounded-lg border-gray-300 bg-gray-100 shadow-sm focus:ring-0 focus:border-gray-300 py-2.5 pr-12 cursor-not-allowed font-semibold text-blue-700" id="selling_price" name="selling_price" readonly="" type="number"/>
<div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-gray-500">
<span class="text-sm">VNĐ</span>
</div>
</div>
<p class="text-[11px] text-gray-400 mt-1 italic">* Tự động tính dựa trên giá vốn và tỉ lệ lợi nhuận</p>
</div>
</div>
</section>
<!-- END: SectionInventoryAndPrice -->
<!-- BEGIN: SectionStatusAndSupplier -->
<section class="p-6">
<h2 class="text-lg font-semibold mb-6 text-gray-800 flex items-center gap-2">
<span class="w-2 h-6 bg-blue-600 rounded-full"></span>
            Phân loại &amp; Trạng thái
          </h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<!-- Nhà cung cấp -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="supplier">Nhà cung cấp</label>
<select class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="supplier" name="supplier">
<option value="">Chọn nhà cung cấp</option>
<option value="supplier_1">Công ty TNHH Giải pháp Công nghệ</option>
<option value="supplier_2">Tổng kho Gia dụng Miền Nam</option>
<option value="supplier_3">Nhà phân phối Thời trang Việt</option>
</select>
</div>
<!-- Trạng thái -->
<div>
<label class="block text-sm font-medium text-gray-700 mb-1" for="status">Trạng thái kinh doanh</label>
<select class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 py-2.5" id="status" name="status">
<option selected="" value="active">Đang kinh doanh</option>
<option value="inactive">Ngừng kinh doanh</option>
</select>
</div>
</div>
</section>
<!-- END: SectionStatusAndSupplier -->
<!-- BEGIN: ActionButtons -->
<footer class="p-6 bg-gray-50 flex items-center justify-end gap-3" data-purpose="form-actions">
<button class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors focus:ring-4 focus:ring-gray-100" type="button">
            Hủy
          </button>
<button class="px-6 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm focus:ring-4 focus:ring-blue-200" type="submit">
            Lưu sản phẩm
          </button>
</footer>
<!-- END: ActionButtons -->
</form>
</main>
<!-- END: FormCard -->
<!-- BEGIN: FooterInfo -->
<div class="mt-6 text-center text-gray-400 text-xs">
<p>© 2023 Inventory Management System. Tất cả quyền được bảo lưu.</p>
</div>
<!-- END: FooterInfo -->
</div>
<!-- END: MainContainer -->
<!-- BEGIN: ScriptLogic -->
<script data-purpose="price-calculation">
    /**
     * Calculate selling price automatically based on cost and profit margin
     */
    const costInput = document.getElementById('cost_price');
    const marginInput = document.getElementById('profit_margin');
    const sellingInput = document.getElementById('selling_price');

    const calculateSellingPrice = () => {
      const cost = parseFloat(costInput.value) || 0;
      const margin = parseFloat(marginInput.value) || 0;
      
      if (cost > 0) {
        const sellingPrice = cost + (cost * (margin / 100));
        sellingInput.value = Math.round(sellingPrice);
      } else {
        sellingInput.value = 0;
      }
    };

    costInput.addEventListener('input', calculateSellingPrice);
    marginInput.addEventListener('input', calculateSellingPrice);
  </script>
<script data-purpose="form-handling">
    /**
     * Handle form submission (UI only)
     */
    document.getElementById('addProductForm').addEventListener('submit', function(e) {
      e.preventDefault();
      alert('Sản phẩm đang được lưu vào hệ thống! (Chức năng mô phỏng)');
      console.log('Form Submitted');
    });
  </script>
<!-- END: ScriptLogic -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
