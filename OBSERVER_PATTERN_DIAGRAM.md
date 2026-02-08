# Observer Pattern - Sơ Đồ Cấu Trúc

## Class Diagram

```mermaid
classDiagram
    class Observer {
        <<abstract>>
        +update(Subject subject) void
    }
    
    class Subject {
        -Observer[] observers
        +attach(Observer observer) void
        +detach(Observer observer) void
        #notify() void
    }
    
    class VideoData {
        -string title
        -string description
        -string name
        +setTitle(string title) void
        +setDescription(string description) void
        +setName(string name) void
        +getTitle() string
        +getDescription() string
        +getName() string
    }
    
    class YoutubeNotify {
        +update(Subject subject) void
    }
    
    class FacebookNotify {
        +update(Subject subject) void
    }
    
    class InstaNotify {
        +update(Subject subject) void
    }
    
    Subject <|-- VideoData : extends
    Observer <|-- YoutubeNotify : implements
    Observer <|-- FacebookNotify : implements
    Observer <|-- InstaNotify : implements
    Subject o-- Observer : observers
    VideoData ..> Observer : notifies
```

## Sequence Diagram - Luồng Hoạt Động

```mermaid
sequenceDiagram
    participant Client as Client (index.php)
    participant VD as VideoData
    participant YT as YoutubeNotify
    participant FB as FacebookNotify
    participant IG as InstaNotify
    
    Client->>VD: new VideoData()
    Client->>YT: new YoutubeNotify()
    Client->>FB: new FacebookNotify()
    Client->>IG: new InstaNotify()
    
    Client->>VD: attach(YoutubeNotify)
    VD->>VD: add to observers[]
    
    Client->>VD: attach(FacebookNotify)
    VD->>VD: add to observers[]
    
    Client->>VD: attach(InstaNotify)
    VD->>VD: add to observers[]
    
    Client->>VD: detach(FacebookNotify)
    VD->>VD: remove from observers[]
    
    Client->>VD: setTitle("Đây là tiêu đề")
    VD->>VD: notify()
    VD->>YT: update(this)
    YT->>YT: display notification
    VD->>IG: update(this)
    IG->>IG: display notification
    
    Client->>VD: setDescription("Đây là mô tả")
    VD->>VD: notify()
    VD->>YT: update(this)
    YT->>YT: display notification
    VD->>IG: update(this)
    IG->>IG: display notification
```

## Component Diagram - Cấu Trúc Thư Mục

```mermaid
graph TD
    A[Observer Pattern] --> B[index.php]
    A --> C[controller/]
    A --> D[service/]
    
    C --> E[VideoData.php]
    
    D --> F[Base/]
    D --> G[Notifies/]
    
    F --> H[Observer.php]
    F --> I[Subject.php]
    
    G --> J[YoutubeNotify.php]
    G --> K[FacebookNotify.php]
    G --> L[InstaNotify.php]
    
    style A fill:#e1f5ff
    style F fill:#fff4e1
    style G fill:#ffe1e1
    style C fill:#e1ffe1
```

## Mô Tả Chi Tiết

### 1. **Observer (Abstract Class)**
- Định nghĩa interface `update()` cho tất cả concrete observers
- Các observer sẽ implement method này để nhận thông báo từ Subject

### 2. **Subject (Concrete Class)**
- Quản lý danh sách observers (`observers[]`)
- Cung cấp methods:
  - `attach()`: Thêm observer vào danh sách
  - `detach()`: Xóa observer khỏi danh sách
  - `notify()`: Thông báo cho tất cả observers khi state thay đổi

### 3. **VideoData (Concrete Subject)**
- Extends từ Subject
- Quản lý state: `title`, `description`, `name`
- Mỗi khi state thay đổi (qua setter), gọi `notify()` để thông báo observers

### 4. **Concrete Observers**
- **YoutubeNotify**: Hiển thị thông báo cho YouTube
- **FacebookNotify**: Hiển thị thông báo cho Facebook
- **InstaNotify**: Hiển thị thông báo cho Instagram
- Mỗi observer implement `update()` để xử lý thông báo theo cách riêng

## Luồng Hoạt Động

1. **Khởi tạo**: Client tạo Subject (VideoData) và các Observers
2. **Đăng ký**: Client attach observers vào subject
3. **Hủy đăng ký** (optional): Client detach observer không cần thiết
4. **Thay đổi state**: Khi VideoData thay đổi (setTitle, setDescription, setName)
5. **Thông báo**: VideoData tự động gọi `notify()`
6. **Cập nhật**: Tất cả observers được gọi `update()` và xử lý theo logic riêng

## Ưu Điểm của Pattern

✅ **Loose Coupling**: Subject và Observer độc lập, không biết chi tiết về nhau  
✅ **Open/Closed Principle**: Thêm observer mới không cần sửa Subject  
✅ **Dynamic Subscription**: Attach/detach observers runtime  
✅ **Broadcast Communication**: Một thay đổi thông báo nhiều observers  

## Use Cases

- Notification systems (Email, SMS, Push notifications)
- Event handling systems
- Model-View synchronization (MVC)
- Real-time data updates
- Message broadcasting
