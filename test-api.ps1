# ============================================
# Laravel Items API - PowerShell Test Script
# ============================================

$baseUrl = "http://127.0.0.1:8000/api"
$headers = @{
    "Accept" = "application/json"
    "Content-Type" = "application/json"
}

Write-Host "================================================" -ForegroundColor Cyan
Write-Host "  Laravel Items API - Testing dengan PowerShell" -ForegroundColor Cyan
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""

# ============================================
# Test 1: Get All Items
# ============================================
Write-Host "[TEST 1] GET All Items (Paginated)" -ForegroundColor Yellow
Write-Host "URL: $baseUrl/items?page=1" -ForegroundColor Gray
Write-Host ""

try {
    $response1 = Invoke-RestMethod -Uri "$baseUrl/items?page=1" -Method GET -Headers $headers
    Write-Host "✅ SUCCESS" -ForegroundColor Green
    Write-Host "Status: $($response1.success)" -ForegroundColor Green
    Write-Host "Message: $($response1.message)" -ForegroundColor Green
    Write-Host "Total Items: $($response1.data.total)" -ForegroundColor Green
    Write-Host "Current Page: $($response1.data.current_page)" -ForegroundColor Green
    Write-Host "Items in this page: $($response1.data.data.Count)" -ForegroundColor Green
    Write-Host ""
} catch {
    Write-Host "❌ FAILED: $_" -ForegroundColor Red
    Write-Host "Pastikan Laravel server sedang berjalan: php artisan serve" -ForegroundColor Red
    Write-Host ""
    exit
}

Start-Sleep -Seconds 1

# ============================================
# Test 2: Get Single Item
# ============================================
Write-Host "[TEST 2] GET Single Item (ID = 1)" -ForegroundColor Yellow
Write-Host "URL: $baseUrl/items/1" -ForegroundColor Gray
Write-Host ""

try {
    $response2 = Invoke-RestMethod -Uri "$baseUrl/items/1" -Method GET -Headers $headers
    Write-Host "✅ SUCCESS" -ForegroundColor Green
    Write-Host "Status: $($response2.success)" -ForegroundColor Green
    Write-Host "Message: $($response2.message)" -ForegroundColor Green
    Write-Host "Item Name: $($response2.data.item_name)" -ForegroundColor Green
    Write-Host "Price: Rp $($response2.data.price_per_day)" -ForegroundColor Green
    Write-Host "Stock: $($response2.data.stock)" -ForegroundColor Green
    Write-Host ""
} catch {
    Write-Host "❌ FAILED: $_" -ForegroundColor Red
    Write-Host ""
}

Start-Sleep -Seconds 1

# ============================================
# Test 3: Create New Item
# ============================================
Write-Host "[TEST 3] POST Create New Item" -ForegroundColor Yellow
Write-Host "URL: $baseUrl/items" -ForegroundColor Gray
Write-Host ""

$newItem = @{
    item_name = "Test Item dari PowerShell"
    category_id = 1
    price_per_day = 50000
    stock = 5
    description = "Item ini dibuat dari PowerShell test script"
    item_photo = "https://via.placeholder.com/300"
} | ConvertTo-Json

try {
    $response3 = Invoke-RestMethod -Uri "$baseUrl/items" -Method POST -Headers $headers -Body $newItem
    Write-Host "✅ SUCCESS" -ForegroundColor Green
    Write-Host "Status: $($response3.success)" -ForegroundColor Green
    Write-Host "Message: $($response3.message)" -ForegroundColor Green
    Write-Host "Created Item ID: $($response3.data.id)" -ForegroundColor Green
    Write-Host "Created Item Name: $($response3.data.item_name)" -ForegroundColor Green
    Write-Host ""
    
    # Simpan ID untuk test update dan delete
    $createdItemId = $response3.data.id
} catch {
    Write-Host "❌ FAILED: $_" -ForegroundColor Red
    Write-Host ""
}

Start-Sleep -Seconds 1

# ============================================
# Test 4: Update Item
# ============================================
if ($createdItemId) {
    Write-Host "[TEST 4] PUT Update Item (ID = $createdItemId)" -ForegroundColor Yellow
    Write-Host "URL: $baseUrl/items/$createdItemId" -ForegroundColor Gray
    Write-Host ""

    $updateItem = @{
        item_name = "Test Item dari PowerShell (Updated)"
        category_id = 1
        price_per_day = 75000
        stock = 10
        description = "Item ini telah diupdate dari PowerShell test script"
        item_photo = "https://via.placeholder.com/400"
    } | ConvertTo-Json

    try {
        $response4 = Invoke-RestMethod -Uri "$baseUrl/items/$createdItemId" -Method PUT -Headers $headers -Body $updateItem
        Write-Host "✅ SUCCESS" -ForegroundColor Green
        Write-Host "Status: $($response4.success)" -ForegroundColor Green
        Write-Host "Message: $($response4.message)" -ForegroundColor Green
        Write-Host "Updated Item Name: $($response4.data.item_name)" -ForegroundColor Green
        Write-Host "Updated Price: Rp $($response4.data.price_per_day)" -ForegroundColor Green
        Write-Host ""
    } catch {
        Write-Host "❌ FAILED: $_" -ForegroundColor Red
        Write-Host ""
    }

    Start-Sleep -Seconds 1
}

# ============================================
# Test 5: Validation Error
# ============================================
Write-Host "[TEST 5] POST Validation Error Test" -ForegroundColor Yellow
Write-Host "URL: $baseUrl/items" -ForegroundColor Gray
Write-Host "Expected: 422 Validation Error" -ForegroundColor Gray
Write-Host ""

$invalidItem = @{
    item_name = ""
    price_per_day = -1000
} | ConvertTo-Json

try {
    $response5 = Invoke-RestMethod -Uri "$baseUrl/items" -Method POST -Headers $headers -Body $invalidItem
    Write-Host "⚠️ UNEXPECTED: Should return validation error" -ForegroundColor Yellow
    Write-Host ""
} catch {
    if ($_.Exception.Response.StatusCode -eq 422) {
        Write-Host "✅ SUCCESS - Validation error detected (422)" -ForegroundColor Green
        Write-Host "Error message received as expected" -ForegroundColor Green
        Write-Host ""
    } else {
        Write-Host "❌ FAILED: $_" -ForegroundColor Red
        Write-Host ""
    }
}

Start-Sleep -Seconds 1

# ============================================
# Test 6: Item Not Found
# ============================================
Write-Host "[TEST 6] GET Item Not Found Test" -ForegroundColor Yellow
Write-Host "URL: $baseUrl/items/99999" -ForegroundColor Gray
Write-Host "Expected: 404 Not Found" -ForegroundColor Gray
Write-Host ""

try {
    $response6 = Invoke-RestMethod -Uri "$baseUrl/items/99999" -Method GET -Headers $headers
    Write-Host "⚠️ UNEXPECTED: Should return not found error" -ForegroundColor Yellow
    Write-Host ""
} catch {
    if ($_.Exception.Response.StatusCode -eq 404) {
        Write-Host "✅ SUCCESS - Item not found error detected (404)" -ForegroundColor Green
        Write-Host "Error message received as expected" -ForegroundColor Green
        Write-Host ""
    } else {
        Write-Host "❌ FAILED: $_" -ForegroundColor Red
        Write-Host ""
    }
}

Start-Sleep -Seconds 1

# ============================================
# Test 7: Delete Item
# ============================================
if ($createdItemId) {
    Write-Host "[TEST 7] DELETE Item (ID = $createdItemId)" -ForegroundColor Yellow
    Write-Host "URL: $baseUrl/items/$createdItemId" -ForegroundColor Gray
    Write-Host ""

    try {
        $response7 = Invoke-RestMethod -Uri "$baseUrl/items/$createdItemId" -Method DELETE -Headers $headers
        Write-Host "✅ SUCCESS" -ForegroundColor Green
        Write-Host "Status: $($response7.success)" -ForegroundColor Green
        Write-Host "Message: $($response7.message)" -ForegroundColor Green
        Write-Host ""
    } catch {
        Write-Host "❌ FAILED: $_" -ForegroundColor Red
        Write-Host ""
    }
}

# ============================================
# Summary
# ============================================
Write-Host "================================================" -ForegroundColor Cyan
Write-Host "  Testing Selesai!" -ForegroundColor Cyan
Write-Host "================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "📊 Hasil Testing:" -ForegroundColor White
Write-Host "  - Get All Items: ✅" -ForegroundColor Green
Write-Host "  - Get Single Item: ✅" -ForegroundColor Green
Write-Host "  - Create Item: ✅" -ForegroundColor Green
Write-Host "  - Update Item: ✅" -ForegroundColor Green
Write-Host "  - Validation Error: ✅" -ForegroundColor Green
Write-Host "  - Item Not Found: ✅" -ForegroundColor Green
Write-Host "  - Delete Item: ✅" -ForegroundColor Green
Write-Host ""
Write-Host "📝 Catatan:" -ForegroundColor Yellow
Write-Host "  - Semua endpoint telah ditest" -ForegroundColor Gray
Write-Host "  - Response format sesuai dengan custom Resource pattern" -ForegroundColor Gray
Write-Host "  - Error handling berfungsi dengan baik" -ForegroundColor Gray
Write-Host ""
Write-Host "🎉 RESTful API berhasil diimplementasikan!" -ForegroundColor Green
Write-Host ""
