<?php
session_start();
include 'includes/header.php';

/* ================= SAMPLE JOB DATA ================= */
$job_orders = [
    "JO1001" => ["status" => "In Progress", "step" => 2, "service" => "Laptop Repair", "date" => "2026-02-10"],
    "JO1002" => ["status" => "Completed", "step" => 3, "service" => "CCTV Installation", "date" => "2026-02-05"],
    "JO1003" => ["status" => "Pending", "step" => 1, "service" => "PC Upgrade", "date" => "2026-02-14"]
];

$result = null;
$searched = false;
$job_no = "";

if(isset($_POST['track'])){
    $job_no = strtoupper(trim($_POST['job_no']));
    $searched = true;
    $result = $job_orders[$job_no] ?? "not_found";
}
?>

<div class="track-wrapper">
    <div class="track-head">
        <h1>Track Order</h1>
        <p>Enter ID for updates.</p>
        
        <form method="POST" class="track-form">
            <input type="text" name="job_no" value="<?= htmlspecialchars($job_no) ?>" placeholder="e.g. JO1001" required>
            <button type="submit" name="track">Track</button>
        </form>
    </div>

    <div class="track-result">
        <?php if($searched && $result === "not_found"): ?>
            <div class="error-msg animate-fade">ID not found. Please check and try again.</div>

        <?php elseif(is_array($result)): ?>
            <div class="status-card animate-up">
                <div class="card-header">
                    <h3><?= htmlspecialchars($job_no); ?></h3>
                    <span><?= $result['service']; ?></span>
                </div>

                <div class="stepper">
                    <div class="step <?= ($result['step'] >= 1) ? 'active' : '' ?>">
                        <div class="icon-circle"><i class="fa-solid fa-receipt"></i></div>
                        <label>Pending</label>
                    </div>
                    
                    <div class="line <?= ($result['step'] >= 2) ? 'active' : '' ?>"></div>
                    
                    <div class="step <?= ($result['step'] >= 2) ? 'active' : '' ?>">
                        <div class="icon-circle"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                        <label>Processing</label>
                    </div>
                    
                    <div class="line <?= ($result['step'] >= 3) ? 'active' : '' ?>"></div>
                    
                    <div class="step <?= ($result['step'] >= 3) ? 'active' : '' ?>">
                        <div class="icon-circle"><i class="fa-solid fa-circle-check"></i></div>
                        <label>Ready</label>
                    </div>
                </div>

                <div class="card-footer">
                    <p>Logged: <?= date('M d, Y', strtotime($result['date'])); ?></p>
                    <p>Status: <b><?= $result['status']; ?></b></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
/* TRACKING PAGE STYLES */
.track-wrapper {
    min-height: 80vh;
    padding: 80px 20px;
    background: #fdfdfd;
    font-family: 'Inter', sans-serif;
}

.track-head {
    max-width: 450px;
    margin: 0 auto 50px;
    text-align: center;
}

.track-head h1 { color: #001f3f; font-size: 32px; font-weight: 700; margin-bottom: 5px; }
.track-head p { color: #888; font-size: 15px; margin-bottom: 30px; }

/* SEARCH BAR */
.track-form {
    display: flex;
    background: #fff;
    padding: 6px;
    border-radius: 50px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    border: 1px solid #eee;
}

.track-form input {
    flex: 1;
    border: none;
    outline: none;
    padding-left: 20px;
    font-size: 16px;
    color: #001f3f;
}

.track-form button {
    background: #F4C430;
    color: #001f3f;
    border: none;
    padding: 12px 28px;
    border-radius: 25px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.track-form button:hover { background: #e3b21f; transform: scale(1.02); }

/* RESULT CARD */
.status-card {
    max-width: 650px;
    margin: 0 auto;
    background: #fff;
    border-radius: 24px;
    border: 1px solid #f0f0f0;
    box-shadow: 0 20px 50px rgba(0,31,63,0.04);
    overflow: hidden;
}

.card-header {
    background: #001f3f;
    padding: 30px 45px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: #fff;
}

.card-header h3 { color: #F4C430; font-size: 22px; margin: 0; }
.card-header span { font-size: 14px; opacity: 0.8; font-weight: 500; }

/* ICON STEPPER */
.stepper {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 60px 50px;
}

.step { text-align: center; position: relative; z-index: 2; }

.icon-circle {
    width: 55px;
    height: 55px;
    background: #f1f5f9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #94a3b8;
    margin: 0 auto 12px;
    transition: 0.4s ease;
}

.step.active .icon-circle {
    background: #F4C430;
    color: #001f3f;
    box-shadow: 0 0 0 8px rgba(244,196,48,0.15);
}

.step label { font-size: 13px; font-weight: 700; color: #94a3b8; }
.step.active label { color: #001f3f; }

.line { flex: 1; height: 3px; background: #f1f5f9; margin-top: -30px; position: relative; z-index: 1; }
.line.active { background: #F4C430; }

.card-footer {
    padding: 25px 45px;
    background: #fcfcfc;
    border-top: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    color: #666;
}

.error-msg { text-align: center; color: #e11d48; font-weight: 600; padding: 20px; }

/* ANIMATIONS */
.animate-up { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?php include 'includes/footer.php'; ?>