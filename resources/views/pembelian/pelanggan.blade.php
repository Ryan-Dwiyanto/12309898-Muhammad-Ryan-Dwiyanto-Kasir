<div class="row">

    <!-- LEFT: DATA PEMBELI -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <div class="mb-4">
                    <h4>Data Pembeli</h4>
                    <small class="text-muted">Pilih status pelanggan</small>
                </div>

                <form>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="status">
                            <option value="non">Bukan Member</option>
                            <option value="member">Member</option>
                        </select>
                    </div>

                    <!-- No Telepon -->
                    <div class="mb-3 d-none" id="inputNoTelepon">
                        <label class="form-label">No Telepon</label>
                        <input type="text" class="form-control" placeholder="No Telepon">
                    </div>

                    <!-- Total Bayar Member -->
                    <div class="mb-3" id="inputTotalBayarMember">
                        <label class="form-label">Total Bayar</label>
                        <input type="text" class="form-control" placeholder="Total Bayar">
                    </div>

                    <!-- Buttons -->
                    <div class="d-flex justify-content-between">
                        <a href="#" class="btn btn-secondary">
                            ← Kembali
                        </a>

                        <button type="submit" class="btn btn-primary">
                            Simpan Transaksi
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <!-- RIGHT: RINGKASAN PEMBELIAN -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">

                <h5 class="mb-3">Ringkasan Pembelian</h5>

                <!-- Table Produk -->
                <div class="table-responsive">
                    <table class="table">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td>Es Krim Walls</td>
                                <td>1</td>
                                <td class="text-end">Rp. 6.700</td>
                            </tr>

                            <tr>
                                <td>Kuaci</td>
                                <td>2</td>
                                <td class="text-end">Rp. 6.600</td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <!-- Total -->
                <div class="d-flex justify-content-between mt-3">
                    <strong>Total</strong>
                    <strong>Rp. 13.300</strong>
                </div>

            </div>
        </div>
    </div>

</div>
