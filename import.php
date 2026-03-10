import pygame
import random
import sys

# Initialize Pygame
pygame.init()

# Screen dimensions
SCREEN_WIDTH = 480
SCREEN_HEIGHT = 800
SCREEN = pygame.display.set_mode((SCREEN_WIDTH, SCREEN_HEIGHT))
pygame.display.set_caption("Galaxy Attack - Space Shooter")

# Colors
WHITE = (255, 255, 255)
BLACK = (0, 0, 0)
RED = (255, 0, 0)
GREEN = (0, 255, 0)
BLUE = (0, 0, 255)
YELLOW = (255, 255, 0)
ORANGE = (255, 165, 0)

# Game constants
FPS = 60
PLAYER_SPEED = 5
BULLET_SPEED = 10
ENEMY_SPEED = 3
BULLET_COOLDOWN = 15

# Player class
class Player(pygame.sprite.Sprite):
    def __init__(self):
        super().__init__()
        self.image = pygame.Surface((50, 40))
        self.image.fill(BLUE)
        # Draw a simple spaceship shape
        pygame.draw.polygon(self.image, WHITE, [(25, 0), (50, 40), (25, 30), (0, 40)])
        self.rect = self.image.get_rect()
        self.rect.centerx = SCREEN_WIDTH // 2
        self.rect.bottom = SCREEN_HEIGHT - 20
        self.speed_x = 0
        self.shoot_delay = 0
        self.lives = 3
        self.score = 0
        
    def update(self):
        # Handle shooting cooldown
        if self.shoot_delay > 0:
            self.shoot_delay -= 1
            
        # Movement
        self.rect.x += self.speed_x
        
        # Keep player on screen
        if self.rect.right > SCREEN_WIDTH:
            self.rect.right = SCREEN_WIDTH
        if self.rect.left < 0:
            self.rect.left = 0
            
    def shoot(self):
        if self.shoot_delay == 0:
            bullet = Bullet(self.rect.centerx, self.rect.top)
            all_sprites.add(bullet)
            bullets.add(bullet)
            self.shoot_delay = BULLET_COOLDOWN
            
    def reset(self):
        self.rect.centerx = SCREEN_WIDTH // 2
        self.rect.bottom = SCREEN_HEIGHT - 20
        self.lives = 3

# Enemy class
class Enemy(pygame.sprite.Sprite):
    def __init__(self):
        super().__init__()
        self.image = pygame.Surface((40, 30))
        self.image.fill(RED)
        # Draw enemy shape
        pygame.draw.polygon(self.image, ORANGE, [(0, 0), (40, 0), (20, 30)])
        self.rect = self.image.get_rect()
        self.rect.x = random.randrange(0, SCREEN_WIDTH - self.rect.width)
        self.rect.y = random.randrange(-100, -40)
        self.speed_y = random.randrange(2, 6)
        self.speed_x = random.randrange(-1, 2)
        
    def update(self):
        self.rect.y += self.speed_y
        self.rect.x += self.speed_x
        
        # Remove if off screen
        if self.rect.top > SCREEN_HEIGHT + 10 or self.rect.left < -25 or self.rect.right > SCREEN_WIDTH + 20:
            self.kill()
            
    def reset(self):
        pass

# Bullet class
class Bullet(pygame.sprite.Sprite):
    def __init__(self, x, y):
        super().__init__()
        self.image = pygame.Surface((6, 15))
        self.image.fill(YELLOW)
        self.rect = self.image.get_rect()
        self.rect.bottom = y
        self.rect.centerx = x
        self.speed_y = -BULLET_SPEED
        
    def update(self):
        self.rect.y += self.speed_y
        if self.rect.bottom < 0:
            self.kill()

# Explosion class
class Explosion(pygame.sprite.Sprite):
    def __init__(self, center):
        super().__init__()
        self.image = pygame.Surface((50, 50))
        self.image.fill(BLACK)
        self.rect = self.image.get_rect()
        self.rect.center = center
        self.frame = 0
        self.last_update = pygame.time.get_ticks()
        self.frame_rate = 50
        
    def update(self):
        now = pygame.time.get_ticks()
        if now - self.last_update > self.frame_rate:
            self.last_update = now
            self.frame += 1
            if self.frame > 10:
                self.kill()
            else:
                # Create explosion effect
                self.image.fill(ORANGE)
                pygame.draw.circle(self.image, RED, (25, 25), 25 - self.frame * 2)

# Star class for background
class Star:
    def __init__(self):
        self.x = random.randrange(SCREEN_WIDTH)
        self.y = random.randrange(SCREEN_HEIGHT)
        self.speed = random.randrange(1, 4)
        self.size = random.randrange(1, 3)
        
    def move(self):
        self.y += self.speed
        if self.y > SCREEN_HEIGHT:
            self.y = 0
            self.x = random.randrange(SCREEN_WIDTH)
            
    def draw(self):
        pygame.draw.circle(SCREEN, WHITE, (self.x, self.y), self.size)

# Create sprite groups
all_sprites = pygame.sprite.Group()
mobs = pygame.sprite.Group()
bullets = pygame.sprite.Group()

# Create player
player = Player()
all_sprites.add(player)

# Create stars for background
stars = [Star() for _ in range(100)]

# Game variables
clock = pygame.time.Clock()
running = True
game_over = False
spawn_delay = 1000
last_spawn = pygame.time.get_ticks()

# Font
font_name = pygame.font.match_font('arial')

def draw_text(surf, text, size, x, y, color=WHITE):
    font = pygame.font.Font(font_name, size)
    text_surface = font.render(text, True, color)
    text_rect = text_surface.get_rect()
    text_rect.midtop = (x, y)
    surf.blit(text_surface, text_rect)

def draw_health_bar(surf, x, y, pct):
    if pct < 0:
        pct = 0
    BAR_LENGTH = 100
    BAR_HEIGHT = 10
    fill = (pct / 100) * BAR_LENGTH
    outline_rect = pygame.Rect(x, y, BAR_LENGTH, BAR_HEIGHT)
    fill_rect = pygame.Rect(x, y, fill, BAR_HEIGHT)
    pygame.draw.rect(surf, GREEN, fill_rect)
    pygame.draw.rect(surf, WHITE, outline_rect, 2)

def show_go_screen():
    """Show game over/start screen"""
    SCREEN.fill(BLACK)
    draw_text(SCREEN, "GALAXY ATTACK", 64, SCREEN_WIDTH / 2, SCREEN_HEIGHT / 4, YELLOW)
    draw_text(SCREEN, "Arrow keys to move, Space to shoot", 22, SCREEN_WIDTH / 2, SCREEN_HEIGHT / 2)
    draw_text(SCREEN, "Press any key to begin", 18, SCREEN_WIDTH / 2, SCREEN_HEIGHT * 3 / 4)
    pygame.display.flip()
    
    waiting = True
    while waiting:
        clock.tick(FPS)
        for event in pygame.event.get():
            if event.type == pygame.QUIT:
                pygame.quit()
                sys.exit()
            if event.type == pygame.KEYUP:
                waiting = False

# Main game loop
while running:
    # Keep loop running at the right speed
    clock.tick(FPS)
    
    if game_over:
        show_go_screen()
        game_over = False
        # Reset game
        all_sprites.empty()
        mobs.empty()
        bullets.empty()
        player = Player()
        all_sprites.add(player)
        player.score = 0
        spawn_delay = 1000
    
    # Process input (events)
    for event in pygame.event.get():
        if event.type == pygame.QUIT:
            running = False
        elif event.type == pygame.KEYDOWN:
            if event.key == pygame.K_SPACE:
                player.shoot()
    
    # Handle continuous key presses
    keys = pygame.key.get_pressed()
    if keys[pygame.K_LEFT]:
        player.speed_x = -PLAYER_SPEED
    elif keys[pygame.K_RIGHT]:
        player.speed_x = PLAYER_SPEED
    else:
        player.speed_x = 0
    
    # Spawn enemies
    now = pygame.time.get_ticks()
    if now - last_spawn > spawn_delay:
        last_spawn = now
        mob = Enemy()
        all_sprites.add(mob)
        mobs.add(mob)
        # Increase difficulty over time
        if spawn_delay > 300:
            spawn_delay -= 5
    
    # Update
    all_sprites.update()
    
    # Check if player hit a mob
    hits = pygame.sprite.spritecollide(player, mobs, True)
    for hit in hits:
        player.lives -= 1
        explosion = Explosion(hit.rect.center)
        all_sprites.add(explosion)
        if player.lives <= 0:
            game_over = True
    
    # Check if bullets hit mobs
    hits = pygame.sprite.groupcollide(mobs, bullets, True, True)
    for hit in hits:
        player.score += 50
        explosion = Explosion(hit.rect.center)
        all_sprites.add(explosion)
    
    # Draw / Render
    SCREEN.fill(BLACK)
    
    # Draw stars
    for star in stars:
        star.move()
        star.draw()
    
    all_sprites.draw(SCREEN)
    
    # Draw HUD
    draw_text(SCREEN, str(player.score), 18, SCREEN_WIDTH / 2, 10)
    draw_health_bar(SCREEN, 5, 5, player.lives * 33)
    
    # Flip the display
    pygame.display.flip()

pygame.quit()