<?php require APPROOT . '/Views/admin/header.php'; ?>

<style>
    .odb-container {
        max-width: 100%;
        margin: 0 0 2rem 0;
        width: 100%;
        font-family: 'Tiro Bangla', 'Outfit', sans-serif;
    }

    .odb-btn-back { 
        display: inline-flex; 
        align-items: center; 
        gap: 8px; 
        color: #64748b; 
        text-decoration: none; 
        font-weight: 700; 
        margin-bottom: 1.2rem; 
        font-size: 0.95rem; 
        transition: color 0.2s ease;
    }
    .odb-btn-back:hover { color: #2563eb; }

    .odb-form-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 2.2rem 2.4rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        color: #0f172a;
    }

    .odb-form-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 1.8rem;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 1.2rem;
    }

    .odb-section-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 1.8rem;
        margin-bottom: 1.8rem;
        position: relative;
    }

    .odb-section-card-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.4rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1.5px solid #e2e8f0;
        padding-bottom: 0.8rem;
    }

    .odb-form-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 1.5rem 2rem;
        align-items: stretch;
    }

    .odb-fields-column {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.1rem 1.4rem;
    }

    .odb-form-grid-bottom {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.2rem 1.5rem;
    }

    .odb-form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .odb-form-group.full-width {
        grid-column: 1 / -1;
    }

    .odb-form-group label {
        font-size: 0.88rem;
        font-weight: 700;
        color: #334155;
    }

    .odb-form-control {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background-color: #ffffff;
        color: #0f172a;
        font-size: 0.95rem;
        font-family: inherit;
        transition: all 0.2s ease;
        outline: none;
        box-sizing: border-box;
    }

    .odb-form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        background-color: #ffffff;
    }

    /* Photo Upload Box - Tall & matched height */
    .odb-photo-upload-box {
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .odb-photo-dropzone {
        border: 2px dashed #94a3b8;
        border-radius: 14px;
        background: #ffffff;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        min-height: 380px;
        height: 100%;
        transition: all 0.2s ease;
        padding: 16px;
        text-align: center;
    }

    .odb-photo-dropzone:hover {
        border-color: #2563eb;
        background: #eff6ff;
    }

    .odb-photo-dropzone i.fa-cloud-arrow-up {
        font-size: 3rem;
        color: #64748b;
        margin-bottom: 10px;
    }

    .odb-photo-dropzone span.upload-label {
        font-size: 0.88rem;
        font-weight: 700;
        color: #475569;
    }

    .odb-photo-file-input {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 5;
    }

    .odb-photo-preview {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: none;
        z-index: 2;
    }

    .odb-photo-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(15, 23, 42, 0.82);
        color: white;
        padding: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        text-align: center;
        z-index: 3;
        display: none;
        transition: all 0.2s;
    }

    .odb-category-pills-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        min-height: 52px;
    }

    .odb-category-pill {
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        user-select: none;
        margin: 0;
    }

    .odb-category-pill input {
        display: none;
    }

    .odb-pill-content {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: #f1f5f9;
        color: #334155;
        border: 1.5px solid #cbd5e1;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 700;
        transition: all 0.2s ease;
    }

    .odb-category-pill input:checked + .odb-pill-content {
        background: #2563eb;
        color: #ffffff;
        border-color: #1d4ed8;
        box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
    }

    .odb-btn-submit {
        background: #2563eb;
        color: #ffffff;
        border: none;
        padding: 0.85rem 2.2rem;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s ease;
        box-shadow: 0 4px 14px rgba(37, 99, 235, 0.3);
    }
    .odb-btn-submit:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
    }

    .picker-btn {
        background: #eff6ff;
        color: #2563eb;
        border: 1.5px solid #bfdbfe;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .picker-btn:hover {
        background: #dbeafe;
        color: #1d4ed8;
    }

    @media (max-width: 900px) {
        .odb-form-grid { grid-template-columns: 1fr; }
        .odb-form-grid-bottom { grid-template-columns: 1fr; }
        .odb-photo-upload-box { grid-column: 1 / -1; grid-row: auto; min-height: 200px; }
    }
</style>

<div class="odb-container">
    <a href="<?= !empty($data['selected_person']['id']) ? URLROOT . '/admin/records_person_view/' . $data['selected_person']['id'] : URLROOT . '/admin/records' ?>" class="odb-btn-back">
        <i class="fa-solid fa-arrow-left"></i> <?= !empty($data['selected_person']) ? htmlspecialchars($data['selected_person']['name']) . '-এর রেকর্ডে ফিরে যান' : 'রেকর্ড লিস্টে ফিরে যান' ?>
    </a>

    <div class="odb-form-card">
        <h1 class="odb-form-title">
            <i class="fa-solid fa-database" style="color: #3b82f6;"></i> <?= !empty($data['selected_person']) ? htmlspecialchars($data['selected_person']['name']) . '-এর জন্য নতুন রেকর্ড যোগ করুন' : 'নতুন ডাটা রেকর্ড যোগ করুন' ?>
        </h1>

        <form action="<?= URLROOT ?>/admin/records" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
            
            <!-- Person Mode Selector: Choose existing person or Add new person -->
            <?php 
                $selectedPerson = $data['selected_person'] ?? null;
                $preSelectedPersonId = !empty($selectedPerson['id']) ? intval($selectedPerson['id']) : intval($_GET['person_id'] ?? 0);
                $personsList = $data['persons'] ?? []; 
            ?>

            <?php if (!empty($selectedPerson)): ?>
                <!-- Clean Compact Person Summary Header (No repetitive fields!) -->
                <div style="background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border: 1.5px solid #86efac; border-radius: 16px; padding: 18px 22px; margin-bottom: 25px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; box-shadow: 0 4px 15px rgba(22,101,52,0.06);">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div style="width: 58px; height: 58px; border-radius: 14px; overflow: hidden; background: #fff; border: 2px solid #86efac; flex-shrink: 0; box-shadow: 0 4px 10px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center;">
                            <?php if (!empty($selectedPerson['photo'])): ?>
                                <img src="<?= htmlspecialchars($selectedPerson['photo']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <i class="fa-solid fa-user" style="font-size: 1.6rem; color: #16a34a;"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <h3 style="margin: 0; font-size: 1.25rem; font-weight: 800; color: #14532d; font-family: 'Tiro Bangla', sans-serif;">
                                    <?= htmlspecialchars($selectedPerson['name']) ?>
                                </h3>
                                <?php if (!empty($selectedPerson['alias'])): ?>
                                    <span style="background: #bbf7d0; color: #166534; font-size: 0.78rem; font-weight: 700; padding: 2px 8px; border-radius: 12px;">
                                        ডাকনাম: <?= htmlspecialchars($selectedPerson['alias']) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div style="display: flex; align-items: center; gap: 14px; margin-top: 5px; font-size: 0.84rem; color: #15803d; flex-wrap: wrap;">
                                <?php if (!empty($selectedPerson['phone'])): ?>
                                    <span><i class="fa-solid fa-phone" style="font-size: 0.75rem;"></i> <?= htmlspecialchars($selectedPerson['phone']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($selectedPerson['nid_passport'])): ?>
                                    <span><i class="fa-solid fa-id-card" style="font-size: 0.75rem;"></i> NID: <?= htmlspecialchars($selectedPerson['nid_passport']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($selectedPerson['address'])): ?>
                                    <span><i class="fa-solid fa-location-dot" style="font-size: 0.75rem;"></i> <?= htmlspecialchars($selectedPerson['address']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="background: #fff; color: #15803d; font-size: 0.82rem; font-weight: 700; padding: 6px 14px; border-radius: 30px; border: 1px solid #86efac; display: inline-flex; align-items: center; gap: 6px;">
                            <i class="fa-solid fa-check-circle" style="color: #16a34a;"></i> ব্যক্তি সংরক্ষিত
                        </span>
                        <a href="<?= URLROOT ?>/admin/records_add" style="background: white; color: #475569; font-size: 0.82rem; font-weight: 600; padding: 6px 12px; border-radius: 8px; border: 1px solid #cbd5e1; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; transition: 0.15s;" onmouseover="this.style.borderColor='#94a3b8'; this.style.color='#0f172a';" onmouseout="this.style.borderColor='#cbd5e1'; this.style.color='#475569';">
                            <i class="fa-solid fa-user-plus"></i> অন্য ব্যক্তি নির্বাচন
                        </a>
                    </div>

                    <!-- Hidden inputs so this record is safely linked to this person without re-entering details -->
                    <input type="hidden" name="person_id" value="<?= $selectedPerson['id'] ?>">
                    <input type="hidden" name="name" value="<?= htmlspecialchars($selectedPerson['name']) ?>">
                    <input type="hidden" name="alias" value="<?= htmlspecialchars($selectedPerson['alias'] ?? '') ?>">
                    <input type="hidden" name="nid_passport" value="<?= htmlspecialchars($selectedPerson['nid_passport'] ?? '') ?>">
                    <input type="hidden" name="phone" value="<?= htmlspecialchars($selectedPerson['phone'] ?? '') ?>">
                    <input type="hidden" name="gender" value="<?= htmlspecialchars($selectedPerson['gender'] ?? 'Male') ?>">
                    <input type="hidden" name="age" value="<?= htmlspecialchars($selectedPerson['age'] ?? '') ?>">
                    <input type="hidden" name="height_cm" value="<?= htmlspecialchars($selectedPerson['height_cm'] ?? '') ?>">
                    <input type="hidden" name="social_media" value="<?= htmlspecialchars($selectedPerson['social_media'] ?? '') ?>">
                    <input type="hidden" name="address" value="<?= htmlspecialchars($selectedPerson['address'] ?? '') ?>">
                    <input type="hidden" name="is_most_wanted" value="<?= !empty($selectedPerson['is_most_wanted']) ? 1 : 0 ?>">
                    <input type="hidden" name="selected_drive_photo" value="<?= htmlspecialchars($selectedPerson['photo'] ?? '') ?>">
                </div>
            <?php else: ?>
                <!-- Mode 1: Search & Pick existing person or add new -->
                <div class="odb-section-card" style="background: #f0fdf4; border-color: #bbf7d0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <strong style="color: #166534; font-size: 1.05rem; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-user-check" style="font-size: 1.2rem;"></i> ব্যক্তি নির্বাচন (Person Selection)
                            </strong>
                            <p style="margin: 4px 0 0 0; font-size: 0.84rem; color: #15803d;">
                                পূর্বে সংরক্ষিত কোনো ব্যক্তির অধীনে এই রেকর্ডটি যোগ করতে চাইলে নিচে থেকে ব্যক্তি সিলেক্ট করুন অথবা নতুন ব্যক্তির তথ্য পূরণ করুন।
                            </p>
                        </div>

                        <div style="min-width: 320px; flex-grow: 1; max-width: 480px; position: relative;" id="personDropdownWrapper">
                            <!-- Hidden input storing selected person_id -->
                            <input type="hidden" name="person_id" id="personIdInput" value="<?= $preSelectedPersonId ?: '' ?>">
                            
                            <!-- Searchable Custom Input -->
                            <div style="position: relative;">
                                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #16a34a; font-size: 0.95rem;"></i>
                                <input type="text" id="personSearchInput" class="odb-form-control" autocomplete="off" placeholder="নাম, উপনাম বা ফোন দিয়ে ব্যক্তি খুঁজুন বা সিলেক্ট করুন..." style="padding-left: 38px; padding-right: 36px; border-color: #86efac; font-weight: 600; background: #fff;" onclick="togglePersonDropdown(true)" oninput="filterPersonDropdown()">
                                <button type="button" id="clearPersonBtn" onclick="clearSelectedPerson()" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #94a3b8; font-size: 1rem; cursor: pointer; display: none;">
                                    <i class="fas fa-times-circle"></i>
                                </button>
                            </div>

                            <!-- Dropdown Options Menu -->
                            <div id="personDropdownList" style="display: none; position: absolute; top: calc(100% + 5px); left: 0; right: 0; max-height: 280px; overflow-y: auto; background: #ffffff; border: 1.5px solid #86efac; border-radius: 12px; box-shadow: 0 12px 28px rgba(0,0,0,0.12); z-index: 100;">
                                <div class="person-dropdown-item" onclick="selectPersonItem('', 'নতুন ব্যক্তি হিসেবে এন্ট্রি করুন', null)" style="padding: 10px 14px; cursor: pointer; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 10px; transition: background 0.15s;" onmouseover="this.style.background='#f0fdf4'" onmouseout="this.style.background='white'">
                                    <div style="width: 34px; height: 34px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0;">
                                        <i class="fa-solid fa-user-plus"></i>
                                    </div>
                                    <div>
                                        <strong style="font-size: 0.88rem; color: #0f172a; display: block;">-- নতুন ব্যক্তি হিসেবে এন্ট্রি করুন --</strong>
                                        <span style="font-size: 0.75rem; color: #64748b;">ফর্মটি নতুন এন্ট্রির জন্য খালি থাকবে</span>
                                    </div>
                                </div>

                                <?php foreach ($personsList as $per): ?>
                                    <div class="person-dropdown-item" 
                                        data-id="<?= $per['id'] ?>"
                                        data-name="<?= htmlspecialchars($per['name'], ENT_QUOTES, 'UTF-8') ?>"
                                        data-search="<?= htmlspecialchars(strtolower($per['name'] . ' ' . ($per['alias'] ?? '') . ' ' . ($per['phone'] ?? '') . ' ' . ($per['nid_passport'] ?? '')), ENT_QUOTES, 'UTF-8') ?>"
                                        data-person='<?= htmlspecialchars(json_encode($per), ENT_QUOTES, 'UTF-8') ?>'
                                        onclick="selectPersonItem(<?= $per['id'] ?>, '<?= htmlspecialchars(addslashes($per['name']), ENT_QUOTES, 'UTF-8') ?>', this)"
                                        style="padding: 10px 14px; cursor: pointer; border-bottom: 1px solid #f1f5f9; display: flex; align-items: center; gap: 12px; transition: background 0.15s;" 
                                        onmouseover="this.style.background='#f0fdf4'" 
                                        onmouseout="this.style.background='white'">
                                        
                                        <div style="width: 36px; height: 36px; border-radius: 50%; overflow: hidden; background: #f1f5f9; flex-shrink: 0; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center;">
                                            <?php if (!empty($per['photo'])): ?>
                                                <img src="<?= htmlspecialchars($per['photo']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                            <?php else: ?>
                                                <i class="fa-solid fa-user" style="color: #94a3b8; font-size: 0.85rem;"></i>
                                            <?php endif; ?>
                                        </div>

                                        <div style="flex-grow: 1;">
                                            <div style="display: flex; align-items: center; gap: 6px;">
                                                <strong style="font-size: 0.9rem; color: #0f172a;"><?= htmlspecialchars($per['name']) ?></strong>
                                                <?php if (!empty($per['alias'])): ?>
                                                    <span style="font-size: 0.78rem; color: #64748b;">(<?= htmlspecialchars($per['alias']) ?>)</span>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-size: 0.76rem; color: #64748b; margin-top: 2px;">
                                                <?= !empty($per['phone']) ? htmlspecialchars($per['phone']) : 'NID: ' . htmlspecialchars($per['nid_passport'] ?? 'N/A') ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Single Person Information Block (Only when adding brand new person) -->
                <div class="odb-section-card">
                    <div class="odb-section-card-title">
                        <span><i class="fa-solid fa-id-card"></i> ব্যক্তির তথ্য ও ছবি (Single Person Profile)</span>
                        
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <label style="display: inline-flex; align-items: center; gap: 6px; margin: 0; font-size: 0.85rem; color: #854d0e; font-weight: 700; cursor: pointer; background: #fefce8; padding: 5px 12px; border-radius: 20px; border: 1px solid #fde047;">
                                <input type="checkbox" id="isMostWantedCheckbox" name="is_most_wanted" value="1" style="accent-color: #f59e0b; cursor: pointer;">
                                ★ বিশেষ এন্ট্রি
                            </label>
                        </div>
                    </div>

                    <div class="odb-form-grid">
                        <!-- Left: Form inputs column -->
                        <div class="odb-fields-column">
                            <!-- Row 1: Full Name, Alias -->
                            <div class="odb-form-group">
                                <label>পূর্ণ নাম *</label>
                                <input type="text" name="name" id="personName" class="odb-form-control" placeholder="যেমন: কায়সার আহমেদ" required>
                            </div>

                            <div class="odb-form-group">
                                <label>উপনাম (Alias)</label>
                                <input type="text" name="alias" id="personAlias" class="odb-form-control" placeholder="যেমন: কালা কায়সার">
                            </div>

                            <!-- Row 2: NID/Passport, Gender -->
                            <div class="odb-form-group">
                                <label>এনআইডি / পাসপোর্ট নম্বর</label>
                                <input type="text" name="nid_passport" id="personNid" class="odb-form-control" placeholder="1992269123450001">
                            </div>

                            <div class="odb-form-group">
                                <label>লিঙ্গ</label>
                                <select name="gender" id="personGender" class="odb-form-control">
                                    <option value="Male">পুরুষ</option>
                                    <option value="Female">নারী</option>
                                    <option value="Other">অন্যান্য</option>
                                </select>
                            </div>

                            <!-- Row 3: Age, Height -->
                            <div class="odb-form-group">
                                <label>বয়স</label>
                                <input type="number" name="age" id="personAge" class="odb-form-control" placeholder="34">
                            </div>

                            <div class="odb-form-group">
                                <label>উচ্চতা (সেমি)</label>
                                <input type="number" name="height_cm" id="personHeight" class="odb-form-control" placeholder="175">
                            </div>

                            <!-- Row 4: Phone, Social Media Link -->
                            <div class="odb-form-group">
                                <label>ফোন / মোবাইল নম্বর</label>
                                <input type="text" name="phone" id="personPhone" class="odb-form-control" placeholder="+880 1700-000000">
                            </div>

                            <div class="odb-form-group">
                                <label>সোশ্যাল মিডিয়া প্রোফাইল লিংক</label>
                                <input type="url" name="social_media" id="personSocial" class="odb-form-control" placeholder="https://facebook.com/username">
                            </div>

                            <!-- Row 5: Structured Location Selectors & Address -->
                            <div class="odb-form-group full-width">
                                <label>অবস্থান নির্বাচন করুন (বিভাগ / জেলা / থানা)</label>
                                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; margin-bottom: 8px;">
                                    <select class="odb-form-control loc-division" onchange="filterDistricts(this)">
                                        <option value="">-- বিভাগ সিলেক্ট করুন --</option>
                                        <?php 
                                            $locationsList = $data['locations'] ?? [];
                                            $divisions = !empty($locationsList) ? array_unique(array_column($locationsList, 'division')) : ['Dhaka', 'Chattogram', 'Rajshahi', 'Khulna', 'Barishal', 'Sylhet', 'Rangpur', 'Mymensingh'];
                                            sort($divisions);
                                            foreach ($divisions as $div): 
                                        ?>
                                            <option value="<?= htmlspecialchars($div) ?>"><?= htmlspecialchars($div) ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <select class="odb-form-control loc-district" onchange="filterUpazilas(this)" disabled>
                                        <option value="">-- জেলা সিলেক্ট করুন --</option>
                                    </select>

                                    <select class="odb-form-control loc-upazila" onchange="updateFullAddress(this)" disabled>
                                        <option value="">-- থানা / উপজেলা সিলেক্ট করুন --</option>
                                    </select>
                                </div>

                                <label style="font-size: 0.85rem; color: #64748b; font-weight: 700; margin-bottom: 5px; display: block;">সম্পূর্ণ বিবরণ বা অতিরিক্ত বিস্তারিত ঠিকানা</label>
                                <input type="text" name="address" id="personAddress" class="odb-form-control loc-full-address" placeholder="যেমন: বাড়ি #১২, রোড #৪, সাভার, ঢাকা">
                            </div>
                        </div>

                        <!-- Right: Profile Photo URL Box -->
                        <div class="odb-photo-upload-box">
                            <label style="margin: 0 0 6px 0; font-size: 0.95rem; font-weight: 700; display: block;">প্রোফাইল ছবির লিংক (Photo URL)</label>
                            <input type="url" name="photo_url" id="photoUrlInput" class="odb-form-control" placeholder="ছবির ডাইরেক্ট লিংক বা Google Drive ছবির লিংক পেস্ট করুন..." oninput="previewPhotoUrl(this.value)" style="border-radius: 10px; border: 1.5px solid #cbd5e1; padding: 10px 12px; width: 100%; box-sizing: border-box; margin-bottom: 10px;">
                            <div class="odb-photo-dropzone" id="photoDropzoneBox" style="min-height: 170px; cursor: default;">
                                <i class="fa-solid fa-image"></i>
                                <span class="upload-label" style="font-size: 0.9rem;">লিংক পেস্ট করলে ছবি এখানে দেখাবে</span>
                                <img class="odb-photo-preview" id="photoPreviewImg" src="" alt="Preview">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Section Card 2: Interactive Media & Details Bento Grid -->
            <div style="margin-bottom: 25px;">
                <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 15px;">
                    <i class="fa-solid fa-layer-group" style="color: #2563eb; font-size: 1.25rem;"></i>
                    <h3 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: #0f172a; font-family: 'Tiro Bangla', sans-serif;">ক্যাটাগরি, মিডিয়া ও রেকর্ডের বিবরণ</h3>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px;">
                    
                    <!-- Card 1: Category Selector Card -->
                    <div style="background: white; border-radius: 18px; border: 1.5px solid #e2e8f0; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; flex-direction: column;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 38px; height: 38px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 1.05rem;">
                                    <i class="fa-solid fa-tags"></i>
                                </div>
                                <div>
                                    <h4 style="margin: 0; font-size: 0.98rem; font-weight: 800; color: #0f172a;">ক্যাটাগরি নির্বাচন</h4>
                                    <span style="font-size: 0.78rem; color: #64748b;">একাধিক সিলেক্ট করা যাবে</span>
                                </div>
                            </div>
                            <a href="<?= URLROOT ?>/admin/records_categories" target="_blank" style="font-size: 0.8rem; color: #2563eb; text-decoration: none; font-weight: 700; background: #f0fdf4; padding: 4px 10px; border-radius: 8px; border: 1px solid #bbf7d0;">
                                <i class="fa-solid fa-cog"></i> ম্যানেজ
                            </a>
                        </div>
                        
                        <div style="flex-grow: 1;">
                            <?php $categoriesList = $data['categories'] ?? []; ?>
                            <?php if (!empty($categoriesList)): ?>
                                <div class="odb-category-pills-container" style="max-height: 140px; overflow-y: auto; padding: 4px;">
                                    <?php foreach ($categoriesList as $cat): 
                                        $catName = htmlspecialchars($cat['name']);
                                    ?>
                                        <label class="odb-category-pill">
                                            <input type="checkbox" name="crime_type[]" value="<?= $catName ?>">
                                            <span class="odb-pill-content">
                                                <i class="fa-solid fa-check check-icon" style="display: none; color: #fff;"></i>
                                                <span class="cat-name"><?= $catName ?></span>
                                            </span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <input type="text" name="crime_type" class="odb-form-control" placeholder="যেমন: Financial, Cyber, Public..." style="border-radius: 10px; padding: 10px 14px; border: 1.5px solid #cbd5e1; width: 100%; box-sizing: border-box;">
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Card 2: Video Links Card -->
                    <div style="background: white; border-radius: 18px; border: 1.5px solid #e2e8f0; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; flex-direction: column;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 38px; height: 38px; border-radius: 10px; background: #fee2e2; color: #ef4444; display: flex; align-items: center; justify-content: center; font-size: 1.05rem;">
                                    <i class="fa-solid fa-video"></i>
                                </div>
                                <div>
                                    <h4 style="margin: 0; font-size: 0.98rem; font-weight: 800; color: #0f172a;">ভিডিও লিংকসমূহ (Video Links)</h4>
                                    <span style="font-size: 0.78rem; color: #64748b;">YouTube, Drive ফাইল বা ফোল্ডার লিংক</span>
                                </div>
                            </div>
                        </div>

                        <div style="flex-grow: 1; display: flex; flex-direction: column; gap: 10px;">
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="url" id="videoLinkSingleInput" class="odb-form-control" onkeydown="if(event.key==='Enter'){event.preventDefault();addRecordMediaLink('video');}" placeholder="YouTube, Drive ফাইল বা ফোল্ডার লিংক দিন..." style="font-size: 0.85rem; border-radius: 10px; border: 1.5px solid #cbd5e1; flex: 1; box-sizing: border-box; padding: 9px 12px;">
                                <button type="button" onclick="addRecordMediaLink('video')" style="background: #ef4444; color: #fff; border: none; border-radius: 10px; padding: 9px 14px; font-size: 0.82rem; font-weight: 700; cursor: pointer; white-space: nowrap;">
                                    <i class="fa-solid fa-plus"></i> Add
                                </button>
                            </div>
                            <textarea name="video_links_text" id="videoLinksInput" style="display: none;"></textarea>
                            <div id="videoLinksPreviewList" style="display: flex; flex-direction: column; gap: 6px;"></div>

                            <div style="position: relative;">
                                <i class="fa-solid fa-link" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.85rem;"></i>
                                <input type="url" name="video_url" class="odb-form-control" style="padding-left: 36px; font-size: 0.85rem; border-radius: 10px; border: 1.5px solid #cbd5e1; width: 100%; box-sizing: border-box;" placeholder="প্রাইমারি ভিডিও লিংক (ঐচ্ছিক)...">
                            </div>
                        </div>
                    </div>

                    <!-- Card 3: Document & PDF Links Card -->
                    <div style="background: white; border-radius: 18px; border: 1.5px solid #e2e8f0; padding: 22px; box-shadow: 0 4px 15px rgba(0,0,0,0.02); display: flex; flex-direction: column;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 38px; height: 38px; border-radius: 10px; background: #e0e7ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.05rem;">
                                    <i class="fa-solid fa-file-shield"></i>
                                </div>
                                <div>
                                    <h4 style="margin: 0; font-size: 0.98rem; font-weight: 800; color: #0f172a;">নথি ও PDF লিংকসমূহ</h4>
                                    <span style="font-size: 0.78rem; color: #64748b;">PDF, Drive ফাইল বা ফোল্ডার লিংক</span>
                                </div>
                            </div>
                        </div>

                        <div style="flex-grow: 1; display: flex; flex-direction: column; gap: 10px;">
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <input type="url" id="docLinkSingleInput" class="odb-form-control" onkeydown="if(event.key==='Enter'){event.preventDefault();addRecordMediaLink('doc');}" placeholder="PDF, Drive ফাইল বা ফোল্ডার লিংক দিন..." style="font-size: 0.85rem; border-radius: 10px; border: 1.5px solid #cbd5e1; flex: 1; box-sizing: border-box; padding: 9px 12px;">
                                <button type="button" onclick="addRecordMediaLink('doc')" style="background: #4f46e5; color: #fff; border: none; border-radius: 10px; padding: 9px 14px; font-size: 0.82rem; font-weight: 700; cursor: pointer; white-space: nowrap;">
                                    <i class="fa-solid fa-plus"></i> Add
                                </button>
                            </div>
                            <textarea name="document_links_text" id="docLinksInput" style="display: none;"></textarea>
                            <div id="docLinksPreviewList" style="display: flex; flex-direction: column; gap: 6px;"></div>
                        </div>
                    </div>
                </div>

                <!-- Card 4: Description & Remarks (Full Width Card below) -->
                <div style="background: white; border-radius: 18px; border: 1.5px solid #e2e8f0; padding: 22px; margin-top: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: #f1f5f9; color: #334155; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                            <i class="fa-solid fa-pen-nib"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0; font-size: 0.98rem; font-weight: 800; color: #0f172a;">রেকর্ডের বিবরণ ও পর্যবেক্ষণ</h4>
                            <span style="font-size: 0.78rem; color: #64748b;">ঘটনা, অপরাধের প্রেক্ষাপট বা প্রয়োজনীয় বিস্তারিত নোট</span>
                        </div>
                    </div>
                    <textarea name="description" class="odb-form-control" rows="3" placeholder="রেকর্ডের বিস্তারিত বিবরণ, ঘটনা বা নোট এখানে লিখুন..." style="border-radius: 12px; border: 1.5px solid #cbd5e1; width: 100%; padding: 12px 16px; font-size: 0.92rem; box-sizing: border-box; line-height: 1.5;"></textarea>
                </div>
            </div>

            <!-- Section Card 3: Gallery Photo Links -->
            <div class="odb-section-card">
                <div class="odb-section-card-title">
                    <span><i class="fa-solid fa-images"></i> গ্যালারি ছবির লিংকসমূহ (Photo Gallery Links)</span>
                </div>
                <div class="odb-form-group full-width">
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <input type="url" id="galleryLinkSingleInput" class="odb-form-control" onkeydown="if(event.key==='Enter'){event.preventDefault();addRecordMediaLink('gallery');}" placeholder="ছবির লিংক অথবা Google Drive ফোল্ডার লিংক দিয়ে Add বাটনে ক্লিক করুন..." style="border-radius: 12px; border: 1.5px solid #cbd5e1; flex: 1; padding: 11px 14px; font-size: 0.9rem; box-sizing: border-box;">
                        <button type="button" onclick="addRecordMediaLink('gallery')" style="background: #2563eb; color: #fff; border: none; border-radius: 12px; padding: 11px 18px; font-size: 0.88rem; font-weight: 700; cursor: pointer; white-space: nowrap;">
                            <i class="fa-solid fa-plus"></i> Add
                        </button>
                    </div>
                    <textarea name="gallery_links_text" id="galleryLinksInput" style="display: none;"></textarea>
                    <div id="galleryLinksPreviewGrid" style="display: flex; flex-wrap: wrap; gap: 12px; margin-top: 14px;"></div>
                </div>
            </div>

            <!-- Inline Media Viewer Modal -->
            <div id="recordMediaViewerModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.75); z-index:99999; align-items:center; justify-content:center; padding:20px;" onclick="if(event.target===this){this.style.display='none';document.getElementById('recordMediaViewerBody').innerHTML='';}">
                <div style="background:#fff; border-radius:16px; max-width:920px; width:100%; max-height:88vh; overflow:hidden; display:flex; flex-direction:column;">
                    <div style="padding:14px 20px; border-bottom:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
                        <strong id="recordMediaViewerTitle" style="color:#0f172a;">মিডিয়া প্রিভিউ</strong>
                        <button type="button" onclick="document.getElementById('recordMediaViewerModal').style.display='none';document.getElementById('recordMediaViewerBody').innerHTML='';" style="border:none; background:#f1f5f9; width:32px; height:32px; border-radius:50%; font-size:18px; cursor:pointer;">&times;</button>
                    </div>
                    <div id="recordMediaViewerBody" style="padding:16px; overflow:auto; height:72vh;"></div>
                </div>
            </div>

            <script>
            function previewPhotoUrl(url) {
                const img = document.getElementById('photoPreviewImg');
                if (!img) return;
                url = (url || '').trim();
                const m = url.match(/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/i);
                const src = m ? `https://drive.google.com/thumbnail?id=${m[1]}&sz=w1000` : url;
                if (src) {
                    img.src = src;
                    img.style.display = 'block';
                } else {
                    img.style.display = 'none';
                }
            }
            function toEmbedUrlJS(url) {
                let m = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{6,})/i);
                if (m) return `https://www.youtube.com/embed/${m[1]}`;
                m = url.match(/drive\.google\.com\/(?:drive\/(?:u\/\d+\/)?folders\/)([a-zA-Z0-9_-]+)/i);
                if (m) return `https://drive.google.com/embeddedfolderview?id=${m[1]}#grid`;
                m = url.match(/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/i);
                if (m) return `https://drive.google.com/file/d/${m[1]}/preview`;
                return url;
            }
            function openInlineMediaViewer(url, title) {
                const modal = document.getElementById('recordMediaViewerModal');
                const body = document.getElementById('recordMediaViewerBody');
                document.getElementById('recordMediaViewerTitle').textContent = title || 'মিডিয়া প্রিভিউ';
                const embed = toEmbedUrlJS(url);
                if (/\.(mp4|webm|ogg)(\?|$)/i.test(url)) {
                    body.innerHTML = `<video src="${url}" controls autoplay style="width:100%; max-height:66vh; border-radius:10px; background:#000;"></video>`;
                } else {
                    body.innerHTML = `<iframe src="${embed}" style="width:100%; height:100%; border:none; border-radius:10px;" allowfullscreen></iframe>`;
                }
                modal.style.display = 'flex';
            }
            const recordMediaState = { video: [], doc: [], gallery: [] };

            function syncMediaStateToInputs() {
                const v = document.getElementById('videoLinksInput');
                const d = document.getElementById('docLinksInput');
                const g = document.getElementById('galleryLinksInput');
                if (v) v.value = recordMediaState.video.join('\n');
                if (d) d.value = recordMediaState.doc.join('\n');
                if (g) g.value = recordMediaState.gallery.join('\n');
            }

            function addRecordMediaLink(type) {
                const map = { video: 'videoLinkSingleInput', doc: 'docLinkSingleInput', gallery: 'galleryLinkSingleInput' };
                const inp = document.getElementById(map[type]);
                if (!inp) return;
                const url = (inp.value || '').trim();
                if (!url) return;
                if (!recordMediaState[type].includes(url)) {
                    recordMediaState[type].push(url);
                }
                inp.value = '';
                syncMediaStateToInputs();
                if (type === 'video') renderLinkPreviews('videoLinksInput', 'videoLinksPreviewList', 'video');
                else if (type === 'doc') renderLinkPreviews('docLinksInput', 'docLinksPreviewList', 'doc');
                else renderGalleryLinksPreview();
            }

            function removeRecordMediaLink(type, idx) {
                recordMediaState[type].splice(idx, 1);
                syncMediaStateToInputs();
                if (type === 'video') renderLinkPreviews('videoLinksInput', 'videoLinksPreviewList', 'video');
                else if (type === 'doc') renderLinkPreviews('docLinksInput', 'docLinksPreviewList', 'doc');
                else renderGalleryLinksPreview();
            }

            document.addEventListener('DOMContentLoaded', function() {
                const form = document.getElementById('videoLinksInput')?.closest('form');
                if (form) {
                    form.addEventListener('submit', function() {
                        ['video', 'doc', 'gallery'].forEach(t => addRecordMediaLink(t));
                    });
                }
            });

            async function renderLinkPreviews(inputId, listId, type) {
                const list = document.getElementById(listId);
                if (!list) return;
                const lines = recordMediaState[type] || [];
                list.innerHTML = '';
                for (let idx = 0; idx < lines.length; idx++) {
                    const u = lines[idx];
                    const isFolder = /drive\.google\.com\/drive\/(?:u\/\d+\/)?folders\//i.test(u);
                    const row = document.createElement('div');
                    row.style.cssText = 'display:flex; flex-direction:column; gap:6px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:8px 10px; font-size:12.5px;';
                    row.innerHTML = `
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                            <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap; color:#334155; flex:1;" title="${u.replace(/"/g,'&quot;')}">${isFolder ? '<i class="fa-brands fa-google-drive" style="color:#2563eb; margin-right:5px;"></i>' : ''}${u.replace(/</g,'&lt;')}</span>
                            <button type="button" onclick='openInlineMediaViewer(${JSON.stringify(u)}, "${type === "video" ? "ভিডিও প্রিভিউ" : "ডকুমেন্ট প্রিভিউ"}")' style="background:#2563eb; color:#fff; border:none; border-radius:6px; padding:4px 10px; font-size:11.5px; font-weight:700; cursor:pointer; flex-shrink:0;">
                                <i class="fa-solid fa-eye"></i> ভিউ
                            </button>
                            <button type="button" onclick="removeRecordMediaLink('${type}', ${idx})" style="background:#fee2e2; color:#dc2626; border:none; border-radius:6px; padding:4px 8px; font-size:11.5px; font-weight:700; cursor:pointer; flex-shrink:0;">
                                <i class="fa-solid fa-times"></i>
                            </button>
                        </div>
                    `;
                    list.appendChild(row);
                    if (isFolder) {
                        try {
                            const r = await fetch('<?= URLROOT ?>/admin/records_expand_folder?type=' + encodeURIComponent(type) + '&url=' + encodeURIComponent(u));
                            const d = await r.json();
                            if (d.success && Array.isArray(d.items) && d.items.length > 0) {
                                const sub = document.createElement('div');
                                sub.style.cssText = 'display:flex; flex-wrap:wrap; gap:6px; padding-left:6px;';
                                d.items.forEach(it => {
                                    const btn = document.createElement('button');
                                    btn.type = 'button';
                                    btn.style.cssText = 'background:#fff; border:1px solid #cbd5e1; color:#1e293b; border-radius:6px; padding:4px 8px; font-size:11.5px; cursor:pointer; display:inline-flex; align-items:center; gap:5px;';
                                    btn.innerHTML = `<i class="fa-solid ${type === 'video' ? 'fa-play-circle' : 'fa-file-pdf'}" style="color:${type === 'video' ? '#ef4444' : '#4f46e5'};"></i> ${(it.name || 'ফাইল').replace(/</g,'&lt;')}`;
                                    btn.onclick = () => openInlineMediaViewer(it.url, it.name || 'মিডিয়া প্রিভিউ');
                                    sub.appendChild(btn);
                                });
                                row.appendChild(sub);
                            }
                        } catch (e) {}
                    }
                }
            }
            async function renderGalleryLinksPreview() {
                const grid = document.getElementById('galleryLinksPreviewGrid');
                if (!grid) return;
                const lines = recordMediaState.gallery || [];
                grid.innerHTML = '';
                for (let idx = 0; idx < lines.length; idx++) {
                    const u = lines[idx];
                    if (/drive\.google\.com\/drive\/(?:u\/\d+\/)?folders\//i.test(u)) {
                        const folderBadge = document.createElement('div');
                        folderBadge.style.cssText = 'width:100%; display:flex; align-items:center; justify-content:space-between; background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px; padding:6px 10px; font-size:12px;';
                        folderBadge.innerHTML = `<span style="color:#1e40af; font-weight:600; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;"><i class="fa-brands fa-google-drive"></i> ফোল্ডার: ${u.replace(/</g,'&lt;')}</span><button type="button" onclick="removeRecordMediaLink('gallery', ${idx})" style="background:#fee2e2; color:#dc2626; border:none; border-radius:6px; padding:3px 8px; font-size:11px; font-weight:700; cursor:pointer;">মুছুন</button>`;
                        grid.appendChild(folderBadge);
                        try {
                            const r = await fetch('<?= URLROOT ?>/admin/records_expand_folder?type=image&url=' + encodeURIComponent(u));
                            const d = await r.json();
                            if (d.success && Array.isArray(d.items) && d.items.length > 0) {
                                d.items.forEach(it => {
                                    if (it.thumb_url) {
                                        grid.innerHTML += `<a href="javascript:void(0)" onclick='openInlineMediaViewer(${JSON.stringify(it.url)}, ${JSON.stringify(it.name || "ছবি")})'><img src="${it.thumb_url}" style="width:95px; height:95px; object-fit:cover; border-radius:10px; border:1px solid #cbd5e1;"></a>`;
                                    }
                                });
                                continue;
                            }
                        } catch (e) {}
                    } else {
                        const m = u.match(/drive\.google\.com\/(?:file\/d\/|open\?id=|uc\?id=)([a-zA-Z0-9_-]+)/i);
                        const src = m ? `https://drive.google.com/thumbnail?id=${m[1]}&sz=w600` : u;
                        const card = document.createElement('div');
                        card.style.cssText = 'position:relative; width:95px; height:95px;';
                        card.innerHTML = `
                            <img src="${src}" onclick='openInlineMediaViewer(${JSON.stringify(u)}, "ছবি প্রিভিউ")' style="width:95px; height:95px; object-fit:cover; border-radius:10px; border:1px solid #cbd5e1; cursor:pointer;" onerror="this.src='${u}'">
                            <button type="button" onclick="removeRecordMediaLink('gallery', ${idx})" style="position:absolute; top:4px; right:4px; background:rgba(239,68,68,0.92); color:#fff; border:none; border-radius:50%; width:20px; height:20px; font-size:10px; cursor:pointer;">&times;</button>
                        `;
                        grid.appendChild(card);
                    }
                }
            }
            </script>

            <div style="margin-top: 1.5rem; text-align: right;">
                <button type="submit" class="odb-btn-submit">
                    <i class="fa-solid fa-floppy-disk"></i> রেকর্ড সংরক্ষণ করুন
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Reusable Media / Google Drive Picker Modal -->
<div id="mediaModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.65); z-index: 10000; align-items: center; justify-content: center; backdrop-filter: blur(4px); padding: 20px;">
    <div style="background: white; border-radius: 20px; width: 100%; max-width: 850px; max-height: 85vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);">
        <!-- Modal Header -->
        <div style="padding: 16px 22px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; background: #f8fafc;">
            <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 38px; height: 38px; border-radius: 10px; background: #eff6ff; color: #2563eb; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">
                    <i class="fa-brands fa-google-drive"></i>
                </div>
                <div>
                    <h3 style="font-weight: 700; color: #1e293b; margin: 0; font-size: 1.05rem;" id="mediaModalTitle">
                        ফাইল নির্বাচন করুন (Google Drive / Media Library)
                    </h3>
                    <span style="font-size: 0.76rem; color: #64748b;">ক্লিক করে রেকর্ডটির সাথে সরাসরি যুক্ত করুন</span>
                </div>
            </div>
            
            <div style="display: flex; align-items: center; gap: 10px;">
                <select id="modalStorageFilter" onchange="loadMediaLibrary()" style="padding: 6px 12px; border-radius: 8px; border: 1.5px solid #cbd5e1; font-size: 0.82rem; font-weight: 600;">
                    <option value="all">সকল ফাইল (ড্রাইভ + লোকাল)</option>
                    <option value="google_drive" selected>শুধু গুগল ড্রাইভ (Google Drive)</option>
                    <option value="local">শুধু লোকাল স্টোরেজ</option>
                </select>
                <button type="button" onclick="closeMediaModal()" style="background: none; border: none; font-size: 1.4rem; color: #64748b; cursor: pointer; padding: 4px;"><i class="fas fa-times"></i></button>
            </div>
        </div>

        <!-- Modal Body -->
        <div style="padding: 20px; overflow-y: auto; flex: 1; min-height: 320px;">
            <div id="mediaLoading" style="text-align: center; padding: 50px 0; color: #64748b;">
                <i class="fas fa-spinner fa-spin" style="font-size: 2.2rem; color: #2563eb; margin-bottom: 12px;"></i>
                <p style="margin: 0; font-weight: 600;">ফাইল লোড হচ্ছে...</p>
            </div>
            <div id="mediaGrid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(135px, 1fr)); gap: 14px;"></div>
        </div>
    </div>
</div>

<script>
    // Searchable Person Dropdown Logic
    function togglePersonDropdown(show) {
        const list = document.getElementById('personDropdownList');
        if (show) {
            list.style.display = 'block';
            filterPersonDropdown();
        } else {
            setTimeout(() => { list.style.display = 'none'; }, 200);
        }
    }

    function filterPersonDropdown() {
        const term = document.getElementById('personSearchInput').value.toLowerCase().trim();
        const items = document.querySelectorAll('#personDropdownList .person-dropdown-item');
        const clearBtn = document.getElementById('clearPersonBtn');
        
        clearBtn.style.display = term ? 'block' : 'none';

        items.forEach(item => {
            const searchData = item.getAttribute('data-search') || '';
            if (!term || searchData.includes(term) || item.innerText.toLowerCase().includes(term)) {
                item.style.display = 'flex';
            } else {
                item.style.display = 'none';
            }
        });
        document.getElementById('personDropdownList').style.display = 'block';
    }

    function selectPersonItem(id, name, el) {
        document.getElementById('personIdInput').value = id || '';
        document.getElementById('personSearchInput').value = id ? name : '';
        document.getElementById('personDropdownList').style.display = 'none';
        document.getElementById('clearPersonBtn').style.display = id ? 'block' : 'none';

        if (!id || !el) {
            // Reset to empty
            document.getElementById('personName').value = '';
            document.getElementById('personAlias').value = '';
            document.getElementById('personNid').value = '';
            document.getElementById('personPhone').value = '';
            document.getElementById('personAge').value = '';
            document.getElementById('personHeight').value = '';
            document.getElementById('personSocial').value = '';
            document.getElementById('personAddress').value = '';
            document.getElementById('personGender').value = 'Male';
            document.getElementById('isMostWantedCheckbox').checked = false;
            document.getElementById('selectedDrivePhoto').value = '';
            document.getElementById('photoPreviewImg').src = '';
            document.getElementById('photoPreviewImg').style.display = 'none';
            document.getElementById('photoOverlayText').style.display = 'none';
            return;
        }

        const personData = el.getAttribute('data-person');
        if (personData) {
            try {
                const p = JSON.parse(personData);
                document.getElementById('personName').value = p.name || '';
                document.getElementById('personAlias').value = p.alias || '';
                document.getElementById('personNid').value = p.nid_passport || '';
                document.getElementById('personPhone').value = p.phone || '';
                document.getElementById('personAge').value = p.age || '';
                document.getElementById('personHeight').value = p.height_cm || '';
                document.getElementById('personSocial').value = p.social_media || '';
                document.getElementById('personAddress').value = p.address || '';
                if (p.gender) document.getElementById('personGender').value = p.gender;
                document.getElementById('isMostWantedCheckbox').checked = (p.is_most_wanted == 1);

                if (p.photo) {
                    document.getElementById('selectedDrivePhoto').value = p.photo;
                    const prev = document.getElementById('photoPreviewImg');
                    prev.src = p.photo;
                    prev.style.display = 'block';
                    document.getElementById('photoOverlayText').style.display = 'block';
                }
            } catch (e) {
                console.error(e);
            }
        }
    }

    function clearSelectedPerson() {
        selectPersonItem('', '', null);
    }

    // Close dropdown on click outside
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('personDropdownWrapper');
        if (wrapper && !wrapper.contains(e.target)) {
            document.getElementById('personDropdownList').style.display = 'none';
        }
    });

    // Auto-select on page load if preSelectedPersonId exists
    document.addEventListener('DOMContentLoaded', function() {
        const preId = document.getElementById('personIdInput').value;
        if (preId) {
            const targetItem = document.querySelector(`.person-dropdown-item[data-id="${preId}"]`);
            if (targetItem) {
                const name = targetItem.getAttribute('data-name');
                selectPersonItem(preId, name, targetItem);
            }
        }
    });

    // Single Photo Preview
    function previewPhoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const prev = document.getElementById('photoPreviewImg');
                prev.src = e.target.result;
                prev.style.display = 'block';
                document.getElementById('photoOverlayText').style.display = 'block';
                document.getElementById('selectedDrivePhoto').value = ''; // Local upload overrides drive choice
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Gallery Photos Preview (Local PC)
    let selectedDriveGallery = [];
    function previewExtraPhotos(input) {
        renderGalleryPreview();
    }

    function renderGalleryPreview() {
        const container = document.getElementById('extraPhotosPreviewContainer');
        if (!container) return;
        container.innerHTML = '';

        // 1. Render Google Drive picked images
        selectedDriveGallery.forEach((url, idx) => {
            const wrapper = document.createElement('div');
            wrapper.style.cssText = 'position: relative; width: 90px; height: 90px; border-radius: 10px; overflow: hidden; border: 1.5px solid #2563eb; box-shadow: 0 4px 10px rgba(0,0,0,0.06); background: #f8fafc;';
            wrapper.innerHTML = `
                <img src="${url}" style="width:100%; height:100%; object-fit:cover;">
                <span title="Google Drive File" style="position: absolute; top: 4px; left: 4px; background: #2563eb; color: #fff; width: 18px; height: 18px; border-radius: 50%; font-size: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="fa-brands fa-google-drive"></i>
                </span>
                <button type="button" onclick="removeDriveGalleryItem(${idx})" style="position: absolute; top: 4px; right: 4px; background: rgba(239,68,68,0.9); color: #fff; border: none; border-radius: 50%; width: 20px; height: 20px; font-size: 10px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-times"></i>
                </button>
            `;
            container.appendChild(wrapper);
        });

        // 2. Render PC selected images
        const input = document.getElementById('galleryFileInput');
        if (input && input.files) {
            Array.from(input.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const wrapper = document.createElement('div');
                    wrapper.style.cssText = 'position: relative; width: 90px; height: 90px; border-radius: 10px; overflow: hidden; border: 1.5px solid #bfdbfe; box-shadow: 0 4px 10px rgba(0,0,0,0.06); background: #f8fafc;';
                    wrapper.innerHTML = `
                        <img src="${e.target.result}" style="width:100%; height:100%; object-fit:cover;">
                        <span title="Local PC File" style="position: absolute; top: 4px; left: 4px; background: #64748b; color: #fff; width: 18px; height: 18px; border-radius: 50%; font-size: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-laptop"></i>
                        </span>
                    `;
                    container.appendChild(wrapper);
                }
                reader.readAsDataURL(file);
            });
        }
        document.getElementById('selectedDriveGalleryInput').value = JSON.stringify(selectedDriveGallery);
    }

    function removeDriveGalleryItem(idx) {
        selectedDriveGallery.splice(idx, 1);
        renderGalleryPreview();
    }

    // Media Modal State & Handler
    let modalTargetType = null; // 'photo', 'gallery', 'video', 'document'
    let selectedDriveVideos = [];
    let selectedDriveDocs = [];

    function openMediaModalForPhoto() {
        modalTargetType = 'photo';
        document.getElementById('mediaModalTitle').innerHTML = '<i class="fa-brands fa-google-drive"></i> প্রোফাইল ছবি নির্বাচন করুন';
        openMediaModal();
    }

    function openMediaModalForGallery() {
        modalTargetType = 'gallery';
        document.getElementById('mediaModalTitle').innerHTML = '<i class="fa-brands fa-google-drive"></i> গ্যালারি ছবি নির্বাচন করুন';
        openMediaModal();
    }

    function openMediaModalForVideos() {
        modalTargetType = 'video';
        document.getElementById('mediaModalTitle').innerHTML = '<i class="fa-brands fa-google-drive"></i> ভিডিও ফাইল নির্বাচন করুন';
        openMediaModal();
    }

    function openMediaModalForDocs() {
        modalTargetType = 'document';
        document.getElementById('mediaModalTitle').innerHTML = '<i class="fa-brands fa-google-drive"></i> ডকুমেন্ট বা ফাইল নির্বাচন করুন';
        openMediaModal();
    }

    function openMediaModal() {
        document.getElementById('mediaModal').style.display = 'flex';
        loadMediaLibrary();
    }

    function closeMediaModal() {
        document.getElementById('mediaModal').style.display = 'none';
        modalTargetType = null;
    }

    window.addEventListener('click', (e) => {
        if (e.target === document.getElementById('mediaModal')) {
            closeMediaModal();
        }
    });

    function loadMediaLibrary() {
        const grid = document.getElementById('mediaGrid');
        const loading = document.getElementById('mediaLoading');
        const storage = document.getElementById('modalStorageFilter').value;

        grid.innerHTML = '';
        loading.style.display = 'block';

        fetch('<?= URLROOT ?>/admin/api_media?storage=' + encodeURIComponent(storage))
            .then(res => res.json())
            .then(data => {
                loading.style.display = 'none';
                if (!Array.isArray(data) || data.length === 0) {
                    grid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #64748b; padding: 40px 0;">কোনো ফাইল পাওয়া যায়নি।</p>';
                    return;
                }

                data.forEach(file => {
                    const card = document.createElement('div');
                    card.style.cssText = 'border: 1.5px solid #e2e8f0; border-radius: 12px; overflow: hidden; cursor: pointer; transition: 0.2s; background: #ffffff; position: relative; display: flex; flex-direction: column;';
                    
                    const isGdrive = (file.storage === 'google_drive');
                    const badgeHtml = isGdrive 
                        ? `<span style="position: absolute; top: 6px; left: 6px; background: rgba(37,99,235,0.9); color: #fff; padding: 2px 6px; border-radius: 6px; font-size: 10px; font-weight: 700; z-index: 2;"><i class="fa-brands fa-google-drive"></i> GDrive</span>`
                        : `<span style="position: absolute; top: 6px; left: 6px; background: rgba(100,116,139,0.9); color: #fff; padding: 2px 6px; border-radius: 6px; font-size: 10px; font-weight: 700; z-index: 2;"><i class="fas fa-server"></i> Local</span>`;

                    let previewHtml = '';
                    const isImg = file.url.match(/\.(jpeg|jpg|gif|png|webp)($|\?)/i) || isGdrive;
                    if (isImg) {
                        previewHtml = `<img src="${file.url}" style="width: 100%; height: 95px; object-fit: cover;" loading="lazy">`;
                    } else {
                        previewHtml = `<div style="width: 100%; height: 95px; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: #64748b; font-size: 2rem;"><i class="fas fa-file"></i></div>`;
                    }

                    card.innerHTML = `
                        ${badgeHtml}
                        <div style="height: 95px; position: relative; background: #f8fafc; overflow: hidden;">
                            ${previewHtml}
                        </div>
                        <div style="padding: 8px 10px; font-size: 0.76rem; font-weight: 600; color: #1e293b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="${file.name}">
                            ${file.name}
                        </div>
                    `;

                    card.addEventListener('mouseover', () => {
                        card.style.borderColor = '#2563eb';
                        card.style.transform = 'translateY(-2px)';
                        card.style.boxShadow = '0 6px 14px rgba(37,99,235,0.12)';
                    });
                    card.addEventListener('mouseout', () => {
                        card.style.borderColor = '#e2e8f0';
                        card.style.transform = 'none';
                        card.style.boxShadow = 'none';
                    });

                    card.addEventListener('click', () => {
                        handleFileSelection(file);
                        closeMediaModal();
                    });

                    grid.appendChild(card);
                });
            })
            .catch(err => {
                loading.style.display = 'none';
                grid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #ef4444; padding: 40px 0;">ফাইল লোড করতে সমস্যা হয়েছে।</p>';
            });
    }

    function handleFileSelection(file) {
        if (modalTargetType === 'photo') {
            document.getElementById('selectedDrivePhoto').value = file.url;
            const prev = document.getElementById('photoPreviewImg');
            prev.src = file.url;
            prev.style.display = 'block';
            document.getElementById('photoOverlayText').style.display = 'block';
        } else if (modalTargetType === 'gallery') {
            if (!selectedDriveGallery.includes(file.url)) {
                selectedDriveGallery.push(file.url);
                renderGalleryPreview();
            }
        } else if (modalTargetType === 'video') {
            selectedDriveVideos.push({ name: file.name, url: file.url });
            renderDriveVideosList();
        } else if (modalTargetType === 'document') {
            selectedDriveDocs.push({ name: file.name, url: file.url });
            renderDriveDocsList();
        }
    }

    function renderDriveVideosList() {
        const container = document.getElementById('selectedDriveVideosContainer');
        container.innerHTML = '';
        selectedDriveVideos.forEach((v, idx) => {
            const item = document.createElement('div');
            item.style.cssText = 'background: #fff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;';
            item.innerHTML = `
                <div style="display: flex; align-items: center; gap: 8px; overflow: hidden;">
                    <i class="fa-brands fa-google-drive" style="color: #2563eb;"></i>
                    <span style="font-weight: 600; color: #0f172a; text-overflow: ellipsis; white-space: nowrap; overflow: hidden;">${v.name}</span>
                </div>
                <button type="button" onclick="removeDriveVideo(${idx})" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 4px;"><i class="fas fa-trash"></i></button>
            `;
            container.appendChild(item);
        });
        document.getElementById('selectedDriveVideosInput').value = JSON.stringify(selectedDriveVideos);
    }

    function removeDriveVideo(idx) {
        selectedDriveVideos.splice(idx, 1);
        renderDriveVideosList();
    }

    function renderDriveDocsList() {
        const container = document.getElementById('selectedDriveDocsContainer');
        container.innerHTML = '';
        selectedDriveDocs.forEach((d, idx) => {
            const item = document.createElement('div');
            item.style.cssText = 'background: #fff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center; font-size: 0.85rem;';
            item.innerHTML = `
                <div style="display: flex; align-items: center; gap: 8px; overflow: hidden;">
                    <i class="fa-solid fa-file-shield" style="color: #4f46e5;"></i>
                    <span style="font-weight: 600; color: #0f172a; text-overflow: ellipsis; white-space: nowrap; overflow: hidden;">${d.name}</span>
                </div>
                <button type="button" onclick="removeDriveDoc(${idx})" style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 4px;"><i class="fas fa-trash"></i></button>
            `;
            container.appendChild(item);
        });
        document.getElementById('selectedDriveDocsInput').value = JSON.stringify(selectedDriveDocs);
    }

    function removeDriveDoc(idx) {
        selectedDriveDocs.splice(idx, 1);
        renderDriveDocsList();
    }

    // Location Cascade Logic
    const allLocations = <?= json_encode($data['locations'] ?? []) ?>;

    function filterDistricts(selectEl) {
        const division = selectEl.value;
        const formGroup = selectEl.closest('.odb-form-group');
        const districtSelect = formGroup.querySelector('.loc-district');
        const upazilaSelect = formGroup.querySelector('.loc-upazila');

        districtSelect.innerHTML = `<option value="">-- জেলা সিলেক্ট করুন --</option>`;
        upazilaSelect.innerHTML = `<option value="">-- থানা / উপজেলা সিলেক্ট করুন --</option>`;
        upazilaSelect.disabled = true;

        if (!division) {
            districtSelect.disabled = true;
            return;
        }

        const districts = [...new Set(allLocations.filter(l => l.division === division).map(l => l.district))].sort();
        districts.forEach(d => {
            const opt = document.createElement('option');
            opt.value = d;
            opt.textContent = d;
            districtSelect.appendChild(opt);
        });
        districtSelect.disabled = false;
        updateFullAddress(selectEl);
    }

    function filterUpazilas(selectEl) {
        const formGroup = selectEl.closest('.odb-form-group');
        const division = formGroup.querySelector('.loc-division').value;
        const district = selectEl.value;
        const upazilaSelect = formGroup.querySelector('.loc-upazila');

        upazilaSelect.innerHTML = `<option value="">-- থানা / উপজেলা সিলেক্ট করুন --</option>`;

        if (!district) {
            upazilaSelect.disabled = true;
            return;
        }

        const upazilas = allLocations.filter(l => l.division === division && l.district === district).map(l => l.upazila).sort();
        upazilas.forEach(u => {
            const opt = document.createElement('option');
            opt.value = u;
            opt.textContent = u;
            upazilaSelect.appendChild(opt);
        });
        upazilaSelect.disabled = false;
        updateFullAddress(selectEl);
    }

    function updateFullAddress(selectEl) {
        const formGroup = selectEl.closest('.odb-form-group');
        const div = formGroup.querySelector('.loc-division').value;
        const dist = formGroup.querySelector('.loc-district').value;
        const upaz = formGroup.querySelector('.loc-upazila').value;
        const addressInput = formGroup.querySelector('.loc-full-address');

        const parts = [upaz, dist, div].filter(Boolean);
        if (parts.length > 0) {
            addressInput.value = parts.join(', ');
        }
    }
</script>

</div>

<?php require APPROOT . '/Views/admin/footer.php'; ?>
