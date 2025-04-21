<?php
ob_start();
include('config.php');


// Check if the user is logged in
$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$user_name = $_SESSION['user_name'] ?? null;


// Fetch summary data from the database
$total_products_query = "SELECT COUNT(*) AS total_products FROM product";
$total_residents_query = "SELECT COUNT(*) AS total_residents FROM residents";
$total_interests_query = "SELECT COUNT(DISTINCT interests) AS total_interests FROM residents";
$total_votes_query = "SELECT COUNT(*) AS total_votes FROM vote";

$total_products = $conn->query($total_products_query)->fetch_assoc()['total_products'];
$total_residents = $conn->query($total_residents_query)->fetch_assoc()['total_residents'];
$total_interests = $conn->query($total_interests_query)->fetch_assoc()['total_interests'];
$total_votes = $conn->query($total_votes_query)->fetch_assoc()['total_votes'];


?>

    <!-- Main Content -->
        <!-- Summary Section -->
        <div class="row">
            <div class="col-md-3">
                <div class="card text-center p-3">
                    <h5>Total Products</h5>
                    <h3><?php echo $total_products; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3">
                    <h5>Total Residents</h5>
                    <h3><?php echo $total_residents; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3">
                    <h5>Total Interests</h5>
                    <h3><?php echo $total_interests; ?></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center p-3">
                    <h5>Total Votes</h5>
                    <h3><?php echo $total_votes; ?></h3>
                </div>
            </div>
        </div>

        <!-- Reports Section -->
        <div class="row mt-4">
            <!-- Bar Chart for Votes -->
            <div class="col-md-6">
                <div class="card p-3">
                    <h5>Monthly Votes</h5>
                    <canvas id="votesChart"></canvas>
                </div>
            </div>
            <!-- Pie Chart for Interests -->
            <div class="col-md-6">
                <div class="card p-3">
                    <h5>Resident Interests</h5>
                    <canvas id="interestsChart"></canvas>
                </div>
            </div>
        </div>


   
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    

    async function renderVotesChart() {
        const response = await fetch('fetch_votes.php'); // Fetch votes data from PHP
        const data = await response.json();

        const labels = data.map(row => row.month); // Month names
        const votes = data.map(row => row.votes); // Total votes

        const votesCtx = document.getElementById('votesChart').getContext('2d');
        new Chart(votesCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Votes',
                    data: votes,
                    backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#fd7e14']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }


    async function renderInterestsChart() {
    const response = await fetch('fetch_interests.php'); // Fetch interests data from PHP
    const data = await response.json();

    const labels = data.map(row => row.interest); // Interest categories
    const counts = data.map(row => row.count); // Count per interest

    const interestsCtx = document.getElementById('interestsChart').getContext('2d');
    new Chart(interestsCtx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Interests',
                data: counts,
                backgroundColor: ['#007bff', '#28a745', '#ffc107', '#dc3545', '#fd7e14']
            }]
        },
        options: {
            responsive: true,
            indexAxis: 'y', // Horizontal bar chart
            plugins: {
                title: {
                    display: true,
                    text: 'Resident Interests (Horizontal Bar Chart)'
                },
                legend: {
                    display: false
                }
            },
        }
    });
}



    document.addEventListener("DOMContentLoaded", function() {
        renderVotesChart(); // Render the votes bar chart
        renderInterestsChart(); // Render the interests pie chart
    });


    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('collapsed');
    }
    </script>

<?php
// Capture the content
$page_content = ob_get_clean();

// Include the admin layout
include('admin_layout.php');
?>