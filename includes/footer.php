            </div> <!-- flex-grow-1 main-content end -->
        </div> <!-- flex-grow-1 end -->
    </div> <!-- d-flex end -->
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle Script
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            var sidebar = document.getElementById('sidebar');
            if (sidebar.style.display === 'none' || sidebar.style.display === '') {
                sidebar.style.display = 'flex';
                sidebar.style.position = 'absolute';
                sidebar.style.zIndex = '1000';
            } else {
                sidebar.style.display = 'none';
            }
        });
    </script>
</body>
</html>
