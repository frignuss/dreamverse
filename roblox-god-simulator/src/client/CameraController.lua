local ReplicatedStorage = game:GetService("ReplicatedStorage")
local RunService = game:GetService("RunService")
local UserInputService = game:GetService("UserInputService")

local GameConfig = require(ReplicatedStorage:WaitForChild("Shared"):WaitForChild("GameConfig"))

local CameraController = {}

local isDragging = false
local yaw = GameConfig.Camera.Yaw
local distance = GameConfig.Camera.Distance
local targetOffset = Vector3.zero

local function getTargetPosition()
	local world = workspace:FindFirstChild("GodlandsWorld")
	local targetPart = world and world:FindFirstChild("CameraTarget")

	if targetPart and targetPart:IsA("BasePart") then
		return targetPart.Position
	end

	return GameConfig.Camera.Target
end

local function updateCamera()
	local camera = workspace.CurrentCamera
	if not camera then
		return
	end

	local target = getTargetPosition() + targetOffset
	local elevation = GameConfig.Camera.Elevation
	local horizontalDistance = math.cos(elevation) * distance
	local offset = Vector3.new(
		math.cos(yaw) * horizontalDistance,
		math.sin(elevation) * distance,
		math.sin(yaw) * horizontalDistance
	)

	camera.CameraType = Enum.CameraType.Scriptable
	camera.CFrame = CFrame.lookAt(target + offset, target)
	camera.FieldOfView = 42
end

function CameraController.start()
	UserInputService.InputBegan:Connect(function(input, gameProcessed)
		if gameProcessed then
			return
		end

		if input.UserInputType == Enum.UserInputType.MouseButton2 then
			isDragging = true
			UserInputService.MouseBehavior = Enum.MouseBehavior.LockCurrentPosition
		end
	end)

	UserInputService.InputEnded:Connect(function(input)
		if input.UserInputType == Enum.UserInputType.MouseButton2 then
			isDragging = false
			UserInputService.MouseBehavior = Enum.MouseBehavior.Default
		end
	end)

	UserInputService.InputChanged:Connect(function(input, gameProcessed)
		if gameProcessed then
			return
		end

		if input.UserInputType == Enum.UserInputType.MouseMovement and isDragging then
			yaw -= input.Delta.X * 0.006
		elseif input.UserInputType == Enum.UserInputType.MouseWheel then
			distance = math.clamp(
				distance - input.Position.Z * 7,
				GameConfig.Camera.MinDistance,
				GameConfig.Camera.MaxDistance
			)
		end
	end)

	UserInputService.InputBegan:Connect(function(input, gameProcessed)
		if gameProcessed then
			return
		end

		local panAmount = 4
		if input.KeyCode == Enum.KeyCode.W then
			targetOffset += Vector3.new(0, 0, -panAmount)
		elseif input.KeyCode == Enum.KeyCode.S then
			targetOffset += Vector3.new(0, 0, panAmount)
		elseif input.KeyCode == Enum.KeyCode.A then
			targetOffset += Vector3.new(-panAmount, 0, 0)
		elseif input.KeyCode == Enum.KeyCode.D then
			targetOffset += Vector3.new(panAmount, 0, 0)
		end

		local maxOffset = GameConfig.World.IslandRadius * 0.45
		targetOffset = Vector3.new(
			math.clamp(targetOffset.X, -maxOffset, maxOffset),
			0,
			math.clamp(targetOffset.Z, -maxOffset, maxOffset)
		)
	end)

	RunService:BindToRenderStep("GodlandsCamera", Enum.RenderPriority.Camera.Value + 1, updateCamera)
end

return CameraController
