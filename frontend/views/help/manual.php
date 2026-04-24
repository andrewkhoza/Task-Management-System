<?php

use yii\helpers\Html;

$this->title = 'System User Manual | ' . Yii::$app->params['siteName'];
?>

<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
.manual-wrapper {
    font-family: 'Outfit', sans-serif;
    padding: 20px 0 40px;
}

.manual-card {
    background: white;
    border-radius: 16px;
    padding: 35px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
    border: 1px solid rgba(0, 0, 0, 0.02);
}

.accordion-button:not(.collapsed) {
    background-color: rgba(0, 123, 206, 0.05);
    color: #007bce;
    font-weight: 600;
}

.accordion-button {
    font-weight: 500;
    font-size: 1.1rem;
}

.accordion-body {
    color: #4b5563;
    line-height: 1.7;
}

.accordion-body h5 {
    color: #1f2937;
    font-weight: 600;
    margin-top: 1.5rem;
}

.accordion-body ul {
    margin-bottom: 1.5rem;
}

.accordion-body li {
    margin-bottom: 0.5rem;
}
</style>

<div class="container-fluid manual-wrapper">
    <div class="manual-card">
        <div class="d-flex align-items-center mb-4 pb-3 border-bottom">
            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                style="width: 50px; height: 50px; font-size: 1.5rem;">
                <i class="fas fa-book-open"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-0 text-dark">System User Manual</h2>
                <p class="text-muted mb-0 mt-1">Select your role below to view your specific system guidelines and
                    workflows.</p>
            </div>
        </div>

        <div class="accordion" id="manualAccordion">

            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingOne">
                    <button class="accordion-button shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        <i class="fas fa-globe me-2 text-muted"></i> 1. General System Features (All Users)
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                    data-bs-parent="#manualAccordion">
                    <div class="accordion-body">
                        <p>Regardless of your role, the system utilizes several core features to help you navigate your
                            data and manage your daily activities:</p>
                        <ul>
                            <li><strong>Dynamic Data Filters:</strong> At the top of your dashboard, you will find
                                dropdown filters for <strong>Date Ranges</strong>, <strong>Specific Users</strong> (if
                                permitted), and <strong>Task Statuses</strong>. Selecting any of these will instantly
                                update the metrics and tables on your screen.</li>
                            <li><strong>Smart Date Range Picker:</strong> You can select custom dates or use quick
                                presets. Leaving the date range empty will display "All Time" data.</li>
                            <li><strong>Data Exporting:</strong> A dark <strong>Export</strong> button allows you to
                                capture your currently applied filters and download a <strong>CSV spreadsheet
                                    file</strong>. This file will include all visible columns from your grid (Task
                                Title, Assignee, Deadline, Status, etc.) making it perfect for external reporting or
                                meetings.</li>
                            <li><strong>System Pulse / Recent Activity:</strong> A live timeline feed showing the latest
                                actions (e.g., Task Created, Status Updated, Strike Issued) relevant to your permission
                                level.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        <i class="fas fa-user me-2 text-muted"></i> 2. Employee / User Guide
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                    data-bs-parent="#manualAccordion">
                    <div class="accordion-body">
                        <p><em>Your focus is on personal accountability and task execution. This portal helps you
                                organize your daily workload, monitor deadlines, and track performance.</em></p>

                        <h5>My Dashboard (Overview)</h5>
                        <ul>
                            <li><strong>Quick Access:</strong> Click the blue <strong>My Task Board</strong> button at
                                the top right to jump directly into your workflow.</li>
                            <li><strong>Personal KPI Cards:</strong> Track your Total Assigned Tasks, Completed Tasks,
                                Tasks Due Today, and Active Strikes.</li>
                        </ul>

                        <h5>Managing Your Work</h5>
                        <ul>
                            <li><strong>Active Tasks Table:</strong> A table of your pending assignments. You can
                                quickly see the Task Name, Priority, Deadline, and a <strong>Strike column</strong> that
                                visually flags if that specific task has incurred a disciplinary penalty.</li>
                            <li><strong>Taking Action:</strong> Click the <strong>View Task</strong> button next to any
                                assignment to open it. Read the instructions, update the status to "In Progress," and
                                officially mark it as "Completed" to submit your work for verification.</li>
                            <li><strong>Performance History:</strong> A ledger of your past work, including verified
                                tasks and a permanent record of any missed deadlines.</li>
                        </ul>

                        <h5>Deadlines & Disciplinary Strikes</h5>
                        <ul>
                            <li><strong>The 18:00 Deadline:</strong> All task deadlines are strictly enforced at
                                <strong>18:00 (6:00 PM)</strong> on the specified due date.</li>
                            <li><strong>Automatic Strikes:</strong> If your task is still incomplete at exactly 18:00 on
                                its due date, the system will automatically mark it as <strong>Overdue</strong> and
                                immediately issue an <strong>Active Strike</strong> to your profile.</li>
                            <li><strong>The Automatic 3-Strike Rule:</strong> If you accumulate <strong>3 active
                                    strikes</strong>, the system will <strong>automatically block your account</strong>.
                                You will lose access and must speak to HR.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        <i class="fas fa-briefcase me-2 text-muted"></i> 3. Manager Guide
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                    data-bs-parent="#manualAccordion">
                    <div class="accordion-body">
                        <p><em>Your focus is on team productivity, assigning work, enforcing quality control, and
                                monitoring deadlines.</em></p>

                        <h5>Manager Dashboard</h5>
                        <ul>
                            <li>Instantly see your total workload: <strong>Total Tasks</strong> (assigned to you and
                                your team), <strong>Overdue Tasks</strong>, <strong>Declined Tasks</strong>, and
                                <strong>Active Strikes</strong> across your department.</li>
                            <li><strong>Task Overview Table:</strong> A quick-access grid showing active tasks. Note
                                that this table displays both tasks assigned <em>to you</em> and tasks you have assigned
                                <em>to others</em>. It includes a <strong>Strike column</strong> to instantly alert you
                                if a task has breached its deadline.</li>
                        </ul>

                        <h5>Team Monitoring & Quality Control</h5>
                        <ul>
                            <li><strong>Team Tasks:</strong> A complete grid of tasks you manage. Click the green
                                <strong>+ Create Task</strong> button to generate a new assignment and set a strict
                                deadline.</li>
                            <li><strong>Verify Completion:</strong> When an employee finishes a task, it is routed here
                                for your review. You must open the task and either <strong>Verify</strong> (close it
                                successfully) or <strong>Decline</strong> it (send it back for revision).</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingFour">
                    <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        <i class="fas fa-balance-scale me-2 text-muted"></i> 4. HR (Human Resources) Guide
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                    data-bs-parent="#manualAccordion">
                    <div class="accordion-body">
                        <p><em>Your focus is on company-wide compliance, employee performance, workforce productivity,
                                and disciplinary actions.</em></p>

                        <h5>HR & Performance Dashboard</h5>
                        <ul>
                            <li><strong>Workforce KPI Cards:</strong> Track Active Staff, Blocked Users, Completed
                                Tasks, Overdue Tasks, and Active Strikes across the entire company.</li>
                            <li><strong>Employee Performance Overview:</strong> A table showing recent tasks, assignee,
                                status, and a crucial <strong>Disciplinary (Strike)</strong> column that instantly flags
                                if an "Active Strike" is attached to the task or if it is "Clear".</li>
                        </ul>

                        <h5>HR & Oversight (Discipline & Access)</h5>
                        <ul>
                            <li><strong>Missed Deadlines:</strong> A dedicated ledger of all tasks that breached their
                                18:00 due dates.</li>
                            <li><strong>Automatic Blocking:</strong> The system has zero-tolerance for chronic delays.
                                Once an employee accumulates exactly 3 strikes, the system <strong>automatically revokes
                                    their access</strong>. They will instantly appear on your Blocked List for review.
                            </li>
                            <li><strong>Resetting Strikes:</strong> If an employee has successfully appealed a
                                disciplinary issue, click the green circular arrow (Reset Strikes) icon to clear their
                                record.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0 border-bottom">
                <h2 class="accordion-header" id="headingFive">
                    <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                        <i class="fas fa-crown me-2 text-muted"></i> 5. Super Admin Guide
                    </button>
                </h2>
                <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                    data-bs-parent="#manualAccordion">
                    <div class="accordion-body">
                        <p><em>Your focus is on total system oversight, technical support, organizational performance,
                                and data integrity.</em></p>

                        <h5>System Administration</h5>
                        <ul>
                            <li><strong>Manage All Users:</strong> You have complete control over system access.
                                Directory is categorized by Super Admins, Managers, HR, and Users/Employees.</li>
                            <li><strong>Action Controls:</strong> Next to each user, you have powerful administrative
                                controls to <strong>View</strong> profiles, <strong>Update</strong> roles, Force
                                <strong>Password</strong> resets, <strong>Reset Strikes</strong>, or Manually
                                <strong>Disable/Block</strong> accounts.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0">
                <h2 class="accordion-header" id="headingSix">
                    <button class="accordion-button collapsed shadow-none" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                        <i class="fas fa-question-circle me-2 text-muted"></i> 6. Frequently Asked Questions (FAQ)
                    </button>
                </h2>
                <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                    data-bs-parent="#manualAccordion">
                    <div class="accordion-body bg-light rounded mt-3 p-4 border">
                        <p><strong>Q: What exact time are my tasks due?</strong><br>
                            A: All tasks are due at exactly <strong>18:00 (6:00 PM)</strong> on the date specified. If
                            you have not clicked "Completed" by 17:59, the system will automatically trigger a strike at
                            18:00.</p>

                        <p><strong>Q: Why doesn't my date filter work when I select "Due Today"?</strong><br>
                            A: For Employees, the "Due Today" filter explicitly looks for tasks with a deadline of
                            today. If you were assigned a task today, but it is due next week, it will not show up under
                            "Due Today."</p>

                        <p><strong>Q: What happens to strikes if a task is reassigned or the deadline is
                                extended?</strong><br>
                            A: If a Manager or Admin extends a deadline <em>before</em> the 18:00 cutoff, no strike is
                            issued. However, if a strike has <em>already</em> been issued, extending the deadline or
                            reassigning the task to another employee <strong>does not automatically remove the
                                strike</strong> from the original employee's record. A Super Admin or HR representative
                            must manually reset the strike if the delay was justified.</p>

                        <p><strong>Q: What happens when an employee is automatically blocked after 3
                                strikes?</strong><br>
                            A: Their active tasks remain in the system, but their login credentials are immediately
                            suspended. They cannot log in, and a Manager must reassign their open tasks to another
                            active employee to ensure work continues.</p>

                        <p class="mb-0"><strong>Q: If I mark a task as "Completed," is it closed?</strong><br>
                            A: Not immediately. Marking a task as "Completed" sends it to your Manager or Super Admin
                            for review. It is only officially closed once they mark it as "Verified." If they mark it as
                            "Declined," it will return to your Active Tasks.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>