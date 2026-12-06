<?php
include "header.php";
include "connection.php";
$taskId = isset($_GET["taskId"]) ? $_GET["taskId"] : 0;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LMS | Mark Task</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            /* 🎨 Eye-catching Accent: Neon Cyan */
            --accent: #00f2ff;
            --glass-bg: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
            --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        }

        /* 🌗 Adaptable Light Theme Overrides */
        [data-bs-theme="light"] {
            --glass-bg: rgba(255, 255, 255, 0.6);
            --glass-border: rgba(0, 0, 0, 0.05);
            --accent: #0891b2;
            --card-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        body {
            background: radial-gradient(circle at top right, #0f172a, #020617);
            background-attachment: fixed;
            min-height: 100vh;
            transition: 0.4s ease;
        }

        [data-bs-theme="light"] body {
            background: radial-gradient(circle at top right, #f1f5f9, #cbd5e1);
        }

        /* 💎 Liquid Glass UI Card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border: 1px solid var(--glass-border);
            border-radius: 28px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
        }

        .question-box {
            background: rgba(255, 255, 255, 0.02);
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 25px;
            border-left: 4px solid transparent;
            transition: 0.3s;
        }

        /* 🎨 Status Accents */
        .status-correct {
            border-left-color: #10b981 !important;
            background: rgba(16, 185, 129, 0.05);
        }

        .status-wrong {
            border-left-color: #ef4444 !important;
            background: rgba(239, 68, 68, 0.05);
        }

        .form-check-input:checked {
            background-color: var(--accent);
            border-color: var(--accent);
            box-shadow: 0 0 12px rgba(0, 242, 255, 0.4);
        }

        .btn-liquid {
            background: var(--accent);
            color: white;
            border: none;
            padding: 12px 35px;
            border-radius: 14px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-liquid:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 242, 255, 0.3);
            filter: brightness(1.1);
            color: white;
        }

        .score-text {
            font-size: 3.5rem;
            font-weight: 900;
            color: var(--accent);
            line-height: 1;
        }
    </style>
</head>

<body>

    <?php
    if (isset($_SESSION["u"])) {
        $Task_rs = Database::search("SELECT * FROM `tasks` INNER JOIN `sub_unit` ON `tasks`.`sub_unit_SubUnitid`=`sub_unit`.`SubUnitid` WHERE `tasks`.`Tid` = '" . $taskId . "' ");
        $Task_data = $Task_rs->fetch_assoc();
    ?>
        <div class="container py-5">
            <h1 class="text-center mb-5 fw-bold text-uppercase ls-2">Mark Task</h1>

            <div class="glass-card mx-auto" style="max-width: 750px;">

                <div id="resultBoard" class="d-none text-center mb-5 p-4 border border-info rounded-4">
                    <h4 class="fw-bold opacity-75">Your Score</h4>
                    <div class="score-text" id="finalScore">0 / 0</div>
                    <p id="feedbackMsg" class="mt-2 fw-bold"></p>
                    <button class="btn btn-sm btn-outline-info rounded-pill mt-2" onclick="m();">Countinue</button>
                </div>

                <div class="d-flex align-items-center mb-4 pb-4 border-bottom border-white border-opacity-10">
                    <div class="bg-info bg-opacity-10 p-3 rounded-4 me-3">
                        <i class="bi bi-journal-check fs-3 text-info"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold"><?php echo $Task_data["Name"]; ?></h4>
                        <small class="opacity-50"><?php echo $Task_data["name"]; ?> • Due: <?php echo $Task_data["End Date"]; ?></small>
                    </div>
                </div>

                <div id="quizForm">
                    <?php
                    $questin_rs = Database::search("SELECT * FROM `answer_has_questions` 
                    INNER JOIN `questions` ON `answer_has_questions`.`Questions_id`=`questions`.`Qid`
                    INNER JOIN `answer` ON `answer_has_questions`.`answer_Aid`=`answer`.`Aid` 
                    WHERE `tasks_Tid` = '" . $taskId . "' ");
                    $question_num = $questin_rs->num_rows;

                    for ($x = 0; $x < $question_num; $x++) {
                        $questin_data = $questin_rs->fetch_assoc();
                        $options = [$questin_data["option1"], $questin_data["option2"], $questin_data["option3"], $questin_data["option4"], $questin_data["answer"]];

                        $patterns = [[0, 1, 2, 3, 4], [1, 3, 4, 0, 2], [4, 2, 0, 1, 3], [3, 4, 1, 2, 0], [2, 0, 3, 4, 1]];
                        $order = $patterns[$x % count($patterns)];
                    ?>
                        <div class="question-box" id="qBlock<?php echo $x; ?>">
                            <p class="fw-bold mb-3 fs-5">(<?php echo $x + 1; ?>) <?php echo $questin_data["quetion"]; ?></p>

                            <div class="row g-2">
                                <?php foreach ($order as $i => $idx) { ?>
                                    <div class="col-12 col-md-6">
                                        <div class="form-check p-2">
                                            <input class="form-check-input q-radio-<?php echo $x; ?>" type="radio"
                                                name="taskProgress<?php echo $x; ?>"
                                                id="q<?php echo $x; ?>opt<?php echo $i; ?>"
                                                value="<?php echo htmlspecialchars($options[$idx]); ?>"
                                                data-correct="<?php echo ($idx === 4) ? '1' : '0'; ?>">
                                            <label class="form-check-label w-100" for="q<?php echo $x; ?>opt<?php echo $i; ?>" id="label_q<?php echo $x; ?>opt<?php echo $i; ?>">
                                                <?php echo $options[$idx]; ?>
                                            </label>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="d-flex justify-content-end mt-4" id="buttonRow">
                    <button class="btn btn-liquid shadow" onclick="processResults(<?php echo $taskId; ?>);" id="doneBtn">
                        FINISH TASK <i class="bi bi-chevron-right ms-2"></i>
                    </button>
                </div>

            </div>
        </div>
    <?php
    } else {
        echo "<div class='container py-5 text-center'><div class='glass-card d-inline-block px-5'><h4 class='text-danger fw-bold'>Please Login First</h4></div></div>";
    }
    ?>

    <script>
        // Global variables to store the data once processed
        var savedTaskId;
        var savedCorrectCount;

        function processResults(taskId) {
            let total = <?php echo $question_num; ?>;
            let correctCount = 0;

            for (let x = 0; x < total; x++) {
                let radios = document.getElementsByName(`taskProgress${x}`);
                let block = document.getElementById(`qBlock${x}`);

                radios.forEach(radio => {
                    let label = document.getElementById(`label_${radio.id}`);

                    if (radio.getAttribute('data-correct') === '1') {
                        label.classList.add('text-success', 'fw-bold');
                        label.innerHTML += ' <i class="bi bi-check-circle-fill ms-1"></i>';
                    }

                    if (radio.checked) {
                        if (radio.getAttribute('data-correct') === '1') {
                            correctCount++;
                            block.classList.add('status-correct');
                        } else {
                            block.classList.add('status-wrong');
                            label.classList.add('text-danger');
                            label.innerHTML += ' <i class="bi bi-x-circle-fill ms-1"></i>';
                        }
                    }
                    radio.disabled = true;
                });
            }

            // Store values globally to use in the redirect function
            savedTaskId = taskId;
            savedCorrectCount = correctCount;

            // Display Results Board
            document.getElementById('resultBoard').classList.remove('d-none');
            document.getElementById('finalScore').innerText = `${correctCount} / ${total}`;
            document.getElementById('doneBtn').disabled = true;

            let percent = (correctCount / total) * 100;
            document.getElementById('feedbackMsg').innerText = percent >= 50 ? "🎉 Outstanding Performance!" : "📚 Keep Studying!";

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // 🚀 Redirection Function for the "Continue" button
        function m() {
            if (savedTaskId !== undefined && savedCorrectCount !== undefined) {
                // Change 'next_page.php' to your actual destination filename
                window.location.href = "QuestionResult.php?Tid=" + savedTaskId + "&Cont=" + savedCorrectCount;
            } else {
                alert("Please complete the task first!");
            }
        }
    </script>

    <?php include "footer.php"; ?>
</body>

</html>