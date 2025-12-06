<?php
// index.php
include 'db_connect.php';
include 'header.php';

// Fetch upcoming open events
$sql = "SELECT * FROM events 
        WHERE status = 'open' 
        AND event_date >= CURDATE()
        ORDER BY event_date ASC";
$result = mysqli_query($conn, $sql);
?>

<section class="hero-section">
    <div class="hero-content">
        <h1>Book Your Tickets for the Latest Events</h1>
        <p>Discover tech fests, concerts, workshops and more. Reserve your seat in just a few clicks.</p>
        <a href="#events" class="btn primary-btn scroll-to-events">Browse Events</a>
    </div>
</section>

<section class="events-section" id="events">
    <h2 class="section-title">Upcoming Events</h2>

    <div class="events-grid">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="event-card">
                    <div class="event-header">
                        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                        <span class="event-price">₹<?php echo number_format($row['price'], 2); ?></span>
                    </div>
                    <p class="event-description">
                        <?php echo nl2br(htmlspecialchars(substr($row['description'], 0, 120))); ?>...
                    </p>
                    <div class="event-meta">
                        <span>📅 
                            <?php 
                                $date = date("d M Y", strtotime($row['event_date']));
                                echo $date;
                            ?>
                        </span>
                        <span>⏰ <?php echo date("h:i A", strtotime($row['event_time'])); ?></span>
                        <span>📍 <?php echo htmlspecialchars($row['venue']); ?></span>
                    </div>
                    <div class="event-meta secondary">
                        <span>Seats left: <?php echo (int)$row['available_seats']; ?></span>
                    </div>
                    <div class="event-actions">
                        <a href="event_details.php?id=<?php echo $row['id']; ?>" class="btn secondary-btn">
                            View Details
                        </a>
                        <a href="book_ticket.php?id=<?php echo $row['id']; ?>" class="btn primary-btn">
                            Book Now
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="no-events">No upcoming events available right now. Please check back later.</p>
        <?php endif; ?>
    </div>
</section>

<?php
include 'footer.php';
mysqli_close($conn);
?>
